<?php

namespace App\Livewire\Admin;

use App\Enums\PostStatus;
use App\Enums\PostStatusEnum;
use App\Enums\TransactionStatus;
use App\Enums\TransactionStatusEnum;
use App\Enums\UserRole;
use App\Models\AccountPost;
use App\Models\CreditTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AdminDashboard extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $activeTab = 'credits'; // 'credits', 'posts', 'users'

    // Search & Manual Credit Top-up
    public string $userSearch = '';
    public ?int $selectedUserId = null;
    public int $manualCredits = 5;
    public float $manualAmountLkr = 100;
    public string $manualNote = 'Manual WhatsApp receipt approval';

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatingUserSearch(): void
    {
        $this->resetPage();
    }

    // 1. Approve Pending Credit Request
    public function approveTransaction(int $txId): void
    {
        DB::transaction(function () use ($txId) {
            $tx = CreditTransaction::with('user')
                ->where('id', $txId)
                ->where('status', TransactionStatusEnum::PENDING->value)
                ->firstOrFail();

            $tx->update([
                'status' => TransactionStatusEnum::APPROVED->value,
                'approved_by' => auth()->id(),
            ]);

            $tx->user->increment('credits', $tx->credits_added);
        });

        session()->flash('success', 'Transaction approved and credits added to user.');
    }

    // 2. Reject Pending Credit Request
    public function rejectTransaction(int $txId): void
    {
        $tx = CreditTransaction::where('id', $txId)
            ->where('status', TransactionStatusEnum::PENDING->value)
            ->firstOrFail();

        $tx->update([
            'status' => TransactionStatusEnum::REJECTED->value,
            'approved_by' => auth()->id(),
        ]);

        session()->flash('success', 'Transaction rejected.');
    }

    // 3. Manual Credit Top-Up
    public function selectUserForTopup(int $userId): void
    {
        $this->selectedUserId = $userId;
    }

    public function addManualCredits(): void
    {
        $this->validate([
            'selectedUserId' => 'required|exists:users,id',
            'manualCredits' => 'required|integer|min:1',
            'manualAmountLkr' => 'required|numeric|min:0',
            'manualNote' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () {
            $user = User::findOrFail($this->selectedUserId);

            CreditTransaction::create([
                'user_id' => $user->id,
                'amount_lkr' => $this->manualAmountLkr,
                'credits_added' => $this->manualCredits,
                'reference_note' => $this->manualNote,
                'status' => TransactionStatusEnum::APPROVED->value,
                'approved_by' => auth()->id(),
            ]);

            $user->increment('credits', $this->manualCredits);
        });

        $this->reset(['selectedUserId', 'manualCredits', 'manualAmountLkr']);
        $this->manualCredits = 5;
        $this->manualAmountLkr = 100;
        $this->manualNote = 'Manual WhatsApp receipt approval';

        session()->flash('success', 'Manual credits added successfully.');
    }

    // 4. Post Moderation
    public function approvePost(int $postId): void
    {
        $post = AccountPost::findOrFail($postId);
        $post->update([
            'status' => PostStatusEnum::ACTIVE->value,
            'reports_count' => 0,
        ]);

        session()->flash('success', 'Post approved and reports cleared.');
    }

    public function removePost(int $postId): void
    {
        $post = AccountPost::findOrFail($postId);
        $post->update(['status' => PostStatusEnum::REMOVED->value]);

        session()->flash('success', 'Post removed from marketplace.');
    }

    // 5. Ban / Unban Users
    public function toggleBan(int $userId): void
    {
        $user = User::findOrFail($userId);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot ban yourself.');
            return;
        }

        $user->update(['is_banned' => !$user->is_banned]);
        session()->flash('success', $user->is_banned ? 'User has been banned.' : 'User has been unbanned.');
    }

    public function render()
    {
        $pendingTx = CreditTransaction::with('user')
            ->where('status', TransactionStatusEnum::PENDING->value)
            ->latest()
            ->get();

        $posts = AccountPost::with(['user', 'game'])
            ->orderByDesc('reports_count')
            ->latest()
            ->paginate(10, ['*'], 'postsPage');

        $users = User::when($this->userSearch, function ($q) {
            $q->where('name', 'like', '%' . $this->userSearch . '%')
                ->orWhere('email', 'like', '%' . $this->userSearch . '%')
                ->orWhere('whatsapp_number', 'like', '%' . $this->userSearch . '%');
        })
            ->latest()
            ->paginate(10, ['*'], 'usersPage');

        return view('livewire.admin.admin-dashboard', [
            'pendingTx' => $pendingTx,
            'posts' => $posts,
            'users' => $users,
            'totalUsers' => User::count(),
            'activePostsCount' => AccountPost::where('status', PostStatusEnum::ACTIVE->value)->count(),
            'reportedPostsCount' => AccountPost::where('reports_count', '>', 0)->count(),
            'pendingTxCount' => $pendingTx->count(),
        ]);
    }
}
