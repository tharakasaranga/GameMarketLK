<?php

namespace App\Livewire\User;

use App\Enums\PostStatus;
use App\Enums\PostStatusEnum;
use App\Models\AccountPost;
use App\Models\Game;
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
        return [
            'game_id' => 'required|exists:games,id',
            'title' => 'required|string|max:120',
            'price_lkr' => 'required|numeric|min:100',
            'login_type' => 'required|string|max:50',
            'game_attribute_value' => 'nullable|string|max:100',
            'description' => 'required|string|min:10|max:2000',
            'whatsapp_contact' => ['required', 'regex:/^(07\d{8}|947\d{8})$/'],
            'newImages.*' => 'nullable|image|max:2048', // Max 2MB per image
        ];
    }

    public function mount(): void
    {
        $this->whatsapp_contact = auth()->user()->whatsapp_number ?? '';
    }

    public function openCreateForm(): void
    {
        if (auth()->user()->credits < 1) {
            session()->flash('error', 'You need at least 1 credit to create a new post. Please top up your wallet.');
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
        $this->validate();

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
        } else {
            // CREATE new post + deduct 1 credit atomically
            if (auth()->user()->credits < 1) {
                session()->flash('error', 'Insufficient credits to create a post.');
                return;
            }

            DB::transaction(function () use ($uploadedUrls) {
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
                    'status' => PostStatusEnum::PENDING->value,
                    'is_featured' => false,
                ]);

                $user->decrement('credits', 1);
            });

            session()->flash('success', 'Post published successfully! (1 credit used)');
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
    }

    public function deletePost(int $postId): void
    {
        $post = AccountPost::where('id', $postId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $post->delete();
        session()->flash('success', 'Post deleted successfully.');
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
        $cost = 2; // 2 Credits for 7 days featured

        if (auth()->user()->credits < $cost) {
            session()->flash('error', "You need at least {$cost} credits to boost a post for 7 days.");
            return;
        }

        DB::transaction(function () use ($postId, $cost) {
            $post = AccountPost::where('id', $postId)
                ->where('user_id', auth()->id())
                ->firstOrFail();

            $post->update([
                'is_featured' => true,
                'featured_until' => now()->addDays(7),
            ]);

            auth()->user()->decrement('credits', $cost);
        });

        session()->flash('success', 'Post boosted! It will stay featured at the top for 7 days.');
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
