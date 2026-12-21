<?php

namespace App\Livewire\User;

use App\Enums\PostStatus;
use App\Enums\PostStatusEnum;
use App\Models\AccountPost;
use App\Models\Game;
use App\Models\Setting;
use Cloudinary\Cloudinary;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class MyPosts extends Component
{
    use WithFileUploads, WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Modal / Form state
    public bool $showForm = false;
    public ?int $editingPostId = null;

    // Form fields
    public ?int $game_id = null;
    public string $title = '';
    public string $price_lkr = '';
    public string $login_type = 'Google';
    public string $game_attribute_value = '';
    public string $description = '';
    public string $whatsapp_contact = '';
    public array $newImages = [];
    public array $existingImages = [];

    protected function rules(): array
    {
        $requireWhatsapp = Setting::get('require_whatsapp_to_post', '1') === '1';
        $maxImages = (int) Setting::get('max_images_per_post', 5);

        return [
            'game_id' => 'required|exists:games,id',
            'title' => 'required|string|max:120',
            'price_lkr' => 'required|numeric|min:100',
            'login_type' => 'required|string|max:50',
            'game_attribute_value' => 'nullable|string|max:100',
            'description' => 'required|string|min:10|max:2000',
            'whatsapp_contact' => [
                $requireWhatsapp ? 'required' : 'nullable',
                'regex:/^(07\d{8}|947\d{8})$/',
            ],
            'newImages' => ['nullable', 'array', "max:{$maxImages}"],
            'newImages.*' => 'nullable|image|max:2048',
        ];
    }

    public function mount(): void
    {
        $this->whatsapp_contact = auth()->user()->whatsapp_number ?? '';
    }

    public function openCreateForm(): void
    {
        if (Setting::get('maintenance_mode', '0') === '1') {
            session()->flash('error', 'New posts are paused while maintenance is in progress.');
            $this->dispatch('toast', type: 'error', message: 'New posts are paused while maintenance is in progress.');
            return;
        }

        $postCreditCost = (int) Setting::get('post_credit_cost', 1);
        if ($postCreditCost > 0 && auth()->user()->credits < $postCreditCost) {
            $message = "You need at least {$postCreditCost} credits to create a new post.";
            session()->flash('error', $message);
            $this->dispatch('toast', type: 'error', message: $message);
            return;
        }

        if (
            Setting::get('require_whatsapp_to_post', '1') === '1'
            && empty(auth()->user()->whatsapp_number)
        ) {
            $message = 'Add a WhatsApp number to your profile before publishing.';
            session()->flash('error', $message);
            $this->dispatch('toast', type: 'error', message: $message);
            return;
        }

        $this->resetForm();
        $this->showForm = true;
    }

    public function editPost(int $postId): void
    {
        $post = AccountPost::where('id', $postId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $this->editingPostId = $post->id;
        $this->game_id = $post->game_id;
        $this->title = $post->title;
        $this->price_lkr = (string) $post->price_lkr;
        $this->login_type = $post->login_type;
        $this->game_attribute_value = $post->game_attribute_value ?? '';
        $this->description = $post->description;
        $this->whatsapp_contact = $post->whatsapp_contact;
        $this->existingImages = $post->images ?? [];
        $this->newImages = [];
        $this->showForm = true;
    }

    public function savePost(): void
    {
        if (
            !$this->editingPostId
            && Setting::get('maintenance_mode', '0') === '1'
        ) {
            $message = 'New posts are paused while maintenance is in progress.';
            session()->flash('error', $message);
            $this->dispatch('toast', type: 'error', message: $message);
            return;
        }

        $this->validate();

        $maxImages = (int) Setting::get('max_images_per_post', 5);
        if (count($this->existingImages) + count($this->newImages) > $maxImages) {
            $this->addError('newImages', "A listing can have up to {$maxImages} screenshots.");
            return;
        }

        $uploadedUrls = $this->existingImages;

        if (!empty($this->newImages)) {
            $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));

            foreach ($this->newImages as $image) {
                $result = $cloudinary->uploadApi()->upload($image->getRealPath(), [
                    'folder' => 'lk-game-market/posts',
                    'transformation' => [
                        'width' => 1200,
                        'crop' => 'limit',
                        'quality' => 'auto:good',
                        'fetch_format' => 'auto',
                    ],
                ]);
                $uploadedUrls[] = $result['secure_url'];
            }
        }

        if ($this->editingPostId) {
            // UPDATE existing post
            $post = AccountPost::where('id', $this->editingPostId)
                ->where('user_id', auth()->id())
                ->firstOrFail();

            $post->update([
                'game_id' => $this->game_id,
                'title' => $this->title,
                'price_lkr' => $this->price_lkr,
                'login_type' => $this->login_type,
                'game_attribute_value' => $this->game_attribute_value,
                'description' => $this->description,
                'whatsapp_contact' => $this->whatsapp_contact,
                'images' => $uploadedUrls,
            ]);

            session()->flash('success', 'Post updated successfully.');
            $this->dispatch('toast', type: 'success', message: 'Post updated successfully.');
        } else {
            $postCreditCost = (int) Setting::get('post_credit_cost', 1);
            if ($postCreditCost > 0 && auth()->user()->credits < $postCreditCost) {
                $message = "You need at least {$postCreditCost} credits to create a new post.";
                session()->flash('error', $message);
                $this->dispatch('toast', type: 'error', message: $message);
                return;
            }

            $status = Setting::get('post_approval_required', '1') === '1'
                ? PostStatusEnum::PENDING->value
                : PostStatusEnum::ACTIVE->value;
            $expiresAt = now()->addDays((int) Setting::get('post_max_days', 30));

            DB::transaction(function () use ($uploadedUrls, $postCreditCost, $status, $expiresAt) {
                $user = auth()->user();

                AccountPost::create([
                    'user_id' => $user->id,
                    'game_id' => $this->game_id,
                    'title' => $this->title,
                    'price_lkr' => $this->price_lkr,
                    'login_type' => $this->login_type,
                    'game_attribute_value' => $this->game_attribute_value,
                    'description' => $this->description,
                    'whatsapp_contact' => $this->whatsapp_contact,
                    'images' => $uploadedUrls,
                    'status' => $status,
                    'is_featured' => false,
                    'expires_at' => $expiresAt,
                ]);

                if ($postCreditCost > 0) {
                    $user->decrement('credits', $postCreditCost);
                }
            });

            $message = $postCreditCost > 0
                ? "Post published successfully! ({$postCreditCost} credit(s) used)"
                : 'Post published successfully!';
            session()->flash('success', $message);
            $this->dispatch('toast', type: 'success', message: $message);
        }

        $this->closeForm();
    }

    public function markAsSold(int $postId): void
    {
        $post = AccountPost::where('id', $postId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $post->update(['status' => PostStatusEnum::SOLD->value]);
        session()->flash('success', 'Post marked as Sold.');
        $this->dispatch('toast', type: 'success', message: 'Post marked as Sold.');
    }

    public function deletePost(int $postId): void
    {
        $post = AccountPost::where('id', $postId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $post->delete();
        session()->flash('success', 'Post deleted successfully.');
        $this->dispatch('toast', type: 'success', message: 'Post deleted successfully.');
    }

    public function removeExistingImage(int $index): void
    {
        unset($this->existingImages[$index]);
        $this->existingImages = array_values($this->existingImages);
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingPostId',
            'game_id',
            'title',
            'price_lkr',
            'game_attribute_value',
            'description',
            'newImages',
            'existingImages',
        ]);
        $this->login_type = 'Google';
        $this->whatsapp_contact = auth()->user()->whatsapp_number ?? '';
    }

    public function boostPost(int $postId): void
    {
        $cost = (int) Setting::get('boost_credit_cost', 2);
        $duration = (int) Setting::get('boost_duration_days', 7);

        if ($cost > 0 && auth()->user()->credits < $cost) {
            $message = "You need at least {$cost} credits to boost a post for {$duration} days.";
            session()->flash('error', $message);
            $this->dispatch('toast', type: 'error', message: $message);
            return;
        }

        DB::transaction(function () use ($postId, $cost, $duration) {
            $post = AccountPost::where('id', $postId)
                ->where('user_id', auth()->id())
                ->firstOrFail();

            $post->update([
                'is_featured' => true,
                'featured_until' => now()->addDays($duration),
            ]);

            if ($cost > 0) {
                auth()->user()->decrement('credits', $cost);
            }
        });

        $message = "Post boosted! It will stay featured at the top for {$duration} days.";
        session()->flash('success', $message);
        $this->dispatch('toast', type: 'success', message: $message);
    }

    public function render()
    {
        $games = Game::where('is_active', true)->get();
        $selectedGame = $this->game_id ? $games->firstWhere('id', $this->game_id) : null;

        $posts = AccountPost::with('game')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('livewire.user.my-posts', [
            'games' => $games,
            'attributeLabel' => $selectedGame?->attribute_label ?? 'Account Level / Spec',
            'posts' => $posts,
        ]);
    }
}
