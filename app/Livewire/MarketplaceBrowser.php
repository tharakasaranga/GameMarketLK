<?php

namespace App\Livewire;

use App\Enums\PostStatusEnum;
use App\Models\AccountPost;
use App\Models\Game;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class MarketplaceBrowser extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public ?int $game_id = null;
    public ?string $min_price = '';
    public ?string $max_price = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }
    public function updatingGameId(): void
    {
        $this->resetPage();
    }
    public function updatingMinPrice(): void
    {
        $this->resetPage();
    }
    public function updatingMaxPrice(): void
    {
        $this->resetPage();
    }

    public function selectGame(?int $id): void
    {
        $this->game_id = $id;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'game_id', 'min_price', 'max_price']);
        $this->resetPage();
    }

    public function render()
    {
        $games = Game::where('is_active', true)->get();

        $posts = AccountPost::with(['game', 'user'])->where('status', PostStatusEnum::ACTIVE)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->when($this->game_id, fn($q) => $q->where('game_id', $this->game_id))
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%')
                        ->orWhere('game_attribute_value', 'like', '%' . $this->search . '%');
                });
            })
            ->when(is_numeric($this->min_price), fn($q) => $q->where('price_lkr', '>=', (float) $this->min_price))
            ->when(is_numeric($this->max_price), fn($q) => $q->where('price_lkr', '<=', (float) $this->max_price))
            ->paginate(12);

        return view('livewire.marketplace-browser', [
            'games' => $games,
            'posts' => $posts,
        ]);
    }
}
