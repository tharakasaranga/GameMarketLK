<?php

namespace App\Livewire;

use App\Enums\PostStatusEnum;
use App\Models\AccountPost;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PostDetail extends Component
{
    public AccountPost $post;
    public int $activeImageIndex = 0;
    public bool $hasReported = false;

    public function mount(AccountPost $post): void
    {
        if (
            in_array($post->status->value, [PostStatusEnum::PENDING->value, PostStatusEnum::REMOVED->value])
            && (!auth()->check() || (!auth()->user()->isAdmin() && auth()->id() !== $post->user_id))
        ) {
            abort(404);
        }

        $this->post = $post->load(['game', 'user']);
        $this->hasReported = session()->has("reported_post_{$this->post->id}");
    }

    public function selectImage(int $index): void
    {
        $this->activeImageIndex = $index;
    }

    public function reportPost(): void
    {
        if ($this->hasReported) {
            return;
        }

        $this->post->increment('reports_count');
        $this->post->refresh();

        $threshold = (int) Setting::get('auto_hide_reported_threshold', 5);
        if ($threshold > 0 && $this->post->reports_count >= $threshold) {
            $this->post->update(['status' => PostStatusEnum::PENDING->value]);
        }

        session()->put("reported_post_{$this->post->id}", true);
        $this->hasReported = true;

        session()->flash('report_success', 'Thank you. This listing has been reported for admin review.');
        $this->dispatch('toast', type: 'warning', message: 'Thank you. This listing has been reported for admin review.');
    }

    public function render()
    {
        return view('livewire.post-detail');
    }
}
