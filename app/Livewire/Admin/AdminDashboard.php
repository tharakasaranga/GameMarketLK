<?php

namespace App\Livewire\Admin;

use App\Enums\PostStatus;
use App\Enums\PostStatusEnum;
use App\Enums\TransactionStatus;
use App\Enums\TransactionStatusEnum;
use App\Enums\UserRole;
use App\Models\AccountPost;
use App\Models\CreditTransaction;
use App\Models\Setting;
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

    public string $activeTab = 'credits';

    public bool $postApprovalRequired = true;
    public int $postMaxDays = 30;
    public int $autoHideReportThreshold = 5;
    public int $maxImagesPerPost = 5;
    public bool $requireWhatsappToPost = true;
    public int $postCreditCost = 1;
    public int $boostCreditCost = 2;
    public int $boostDurationDays = 7;
    public int $welcomeFreeCredits = 0;
    public bool $maintenanceMode = false;
    public string $adminWhatsappNumber = '94700000000';
    public string $topupOperatingHours = '8:00 AM – 10:00 PM';

    // Search & Manual Credit Top-up
    public string $userSearch = '';
    public ?int $selectedUserId = null;
    public int $manualCredits = 5;
    public float $manualAmountLkr = 100;
    public string $manualNote = 'Manual WhatsApp receipt approval';

    public function mount(): void
    {
        $this->postApprovalRequired = Setting::get('post_approval_required', '1') === '1';
        $this->postMaxDays = (int) Setting::get('post_max_days', 30);
        $this->autoHideReportThreshold = (int) Setting::get('auto_hide_reported_threshold', 5);
        $this->maxImagesPerPost = (int) Setting::get('max_images_per_post', 5);
        $this->requireWhatsappToPost = Setting::get('require_whatsapp_to_post', '1') === '1';
        $this->postCreditCost = (int) Setting::get('post_credit_cost', 1);
        $this->boostCreditCost = (int) Setting::get('boost_credit_cost', 2);
        $this->boostDurationDays = (int) Setting::get('boost_duration_days', 7);
        $this->welcomeFreeCredits = (int) Setting::get('welcome_free_credits', 0);
        $this->maintenanceMode = Setting::get('maintenance_mode', '0') === '1';
        $this->adminWhatsappNumber = (string) Setting::get('admin_whatsapp_number', '94700000000');
        $this->topupOperatingHours = (string) Setting::get(
            'topup_operating_hours',
            '8:00 AM – 10:00 PM'
        );
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatingUserSearch(): void
    {
        $this->resetPage();
    }

    public function saveSettings(): void
    {
        $this->validate([
            'postApprovalRequired' => 'required|boolean',
            'postMaxDays' => 'required|integer|min:1|max:365',
            'autoHideReportThreshold' => 'required|integer|min:0|max:100',
            'maxImagesPerPost' => 'required|integer|min:1|max:20',
            'requireWhatsappToPost' => 'required|boolean',
            'postCreditCost' => 'required|integer|min:0|max:100',
            'boostCreditCost' => 'required|integer|min:0|max:100',
            'boostDurationDays' => 'required|integer|min:1|max:365',
            'welcomeFreeCredits' => 'required|integer|min:0|max:1000',
            'maintenanceMode' => 'required|boolean',
            'adminWhatsappNumber' => ['required', 'regex:/^947\d{8}$/'],
            'topupOperatingHours' => 'required|string|max:100',
        ]);

        Setting::set('post_approval_required', $this->postApprovalRequired ? '1' : '0', 'posts');
        Setting::set('post_max_days', (string) $this->postMaxDays, 'posts');
        Setting::set(
            'auto_hide_reported_threshold',
            (string) $this->autoHideReportThreshold,
            'posts'
        );
        Setting::set('max_images_per_post', (string) $this->maxImagesPerPost, 'posts');
        Setting::set(
            'require_whatsapp_to_post',
            $this->requireWhatsappToPost ? '1' : '0',
            'posts'
        );
        Setting::set('post_credit_cost', (string) $this->postCreditCost, 'credits');
        Setting::set('boost_credit_cost', (string) $this->boostCreditCost, 'credits');
        Setting::set('boost_duration_days', (string) $this->boostDurationDays, 'credits');
        Setting::set('welcome_free_credits', (string) $this->welcomeFreeCredits, 'credits');
        Setting::set('maintenance_mode', $this->maintenanceMode ? '1' : '0', 'general');
        Setting::set('admin_whatsapp_number', $this->adminWhatsappNumber, 'general');
        Setting::set('topup_operating_hours', $this->topupOperatingHours, 'general');

        session()->flash('success', 'Platform settings saved successfully.');
        $this->dispatch('toast', type: 'success', message: 'Platform settings saved successfully.');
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
        $this->dispatch('toast', type: 'success', message: 'Transaction approved and credits added to user.');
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
        $this->dispatch('toast', type: 'success', message: 'Transaction rejected.');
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
        $this->dispatch('toast', type: 'success', message: 'Manual credits added successfully.');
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
        $this->dispatch('toast', type: 'success', message: 'Post approved and reports cleared.');
    }

    public function removePost(int $postId): void
    {
        $post = AccountPost::findOrFail($postId);
        $post->update(['status' => PostStatusEnum::REMOVED->value]);

        session()->flash('success', 'Post removed from marketplace.');
        $this->dispatch('toast', type: 'success', message: 'Post removed from marketplace.');
    }

    // 5. Ban / Unban Users
    public function toggleBan(int $userId): void
    {
        $user = User::findOrFail($userId);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot ban yourself.');
            $this->dispatch('toast', type: 'error', message: 'You cannot ban yourself.');
            return;
        }

        $user->update(['is_banned' => !$user->is_banned]);
        session()->flash('success', $user->is_banned ? 'User has been banned.' : 'User has been unbanned.');
        $this->dispatch('toast', type: 'success', message: $user->is_banned ? 'User has been banned.' : 'User has been unbanned.');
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
            'pendingPostsCount' => AccountPost::where('status', PostStatusEnum::PENDING->value)->count(),
            'expiredPostsCount' => AccountPost::whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->count(),
            'pendingTxCount' => $pendingTx->count(),
        ]);
    }
}
