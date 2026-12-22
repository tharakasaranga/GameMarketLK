<div>
    {{-- Hero Section --}}
    <section class="gm-hero text-white py-5">
        <div class="container text-center">
            <img src="{{ asset('images/logo.png') }}" alt="{{ __('messages.app_name') }}"
                class="gm-hero-logo d-block mx-auto mb-3">
            <h1 class="display-6 fw-bold mb-2">{{ __('messages.hero_title') }}</h1>
            <p class="gm-hero-copy lead opacity-75 mx-auto mb-4">
                {{ __('messages.hero_subtitle') }}
            </p>

            {{-- Search Bar --}}
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden">
                        <span class="input-group-text bg-body border-0">
                            <i class="bi bi-search text-primary"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="form-control border-0 rounded-0"
                            placeholder="{{ __('messages.search_placeholder') }}">
                        @if ($search !== '')
                            <button type="button" wire:click="$set('search', '')"
                                class="btn btn-light border-0" aria-label="{{ __('messages.clear_search') }}">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        @endif
                    </div>
                    <a href="{{ route('user.posts') }}" class="btn btn-success touch-target mt-3 fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i>{{ __('messages.sell_account') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-4">
        {{-- Direct Top-Up Shop Ad Banner Slot --}}
        <div
            class="alert alert-info d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 shadow-sm border-0 mb-4">
            <div>
                <h6 class="fw-bold mb-0"><i class="bi bi-megaphone-fill me-2"></i>{{ __('messages.ad_banner_title') }}
                </h6>
                <small>{{ __('messages.ad_banner_sub') }}</small>
            </div>
            <a href="https://wa.me/{{ \App\Models\Setting::get('admin_whatsapp_number', '94700000000') }}"
                target="_blank"
                class="btn btn-info btn-sm fw-semibold">
                <i class="bi bi-whatsapp me-1"></i>WhatsApp
            </a>
        </div>

        {{-- Game Category Pills --}}
        <div class="d-flex flex-nowrap gap-2 mb-3 overflow-auto pb-2 gm-category-scroll">
            <button wire:click="selectGame(null)" wire:target="selectGame" wire:loading.attr="disabled"
                wire:loading.class="opacity-75 cursor-wait"
                class="gm-category-pill btn btn-sm flex-shrink-0 touch-target {{ is_null($game_id) ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ __('messages.all_games') }}
            </button>
            @foreach ($games as $game)
                <button wire:click="selectGame({{ $game->id }})" wire:target="selectGame"
                    wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                    class="gm-category-pill btn btn-sm flex-shrink-0 touch-target {{ $game_id === $game->id ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ $game->name }}
                </button>
            @endforeach
        </div>

        <button class="btn btn-outline-secondary btn-sm w-100 d-lg-none mb-2 touch-target"
            type="button" data-bs-toggle="collapse" data-bs-target="#marketplace-filter-panel"
            aria-expanded="false" aria-controls="marketplace-filter-panel">
            <i class="bi bi-sliders me-1"></i>{{ __('messages.filter_options') }}
        </button>

        {{-- Price Range Filter Bar --}}
        <div id="marketplace-filter-panel" class="collapse d-lg-block">
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-body">
            <div class="card-body py-3">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-sm-6 col-md-4">
                        <input type="number" wire:model.live.debounce.400ms="min_price"
                            class="form-control form-control-sm" placeholder="{{ __('messages.min_price') }}">
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <input type="number" wire:model.live.debounce.400ms="max_price"
                            class="form-control form-control-sm" placeholder="{{ __('messages.max_price') }}">
                    </div>
                    <div class="col-12 col-md-4 text-md-end">
                        <button wire:click="resetFilters" wire:target="resetFilters" wire:loading.attr="disabled"
                            wire:loading.class="opacity-75 cursor-wait"
                            class="btn btn-outline-danger btn-sm w-100 w-md-auto">
                        <span wire:loading.remove wire:target="resetFilters"><i
                                class="bi bi-arrow-counterclockwise me-1"></i>{{ __('messages.reset_filters') }}</span>
                        <span wire:loading wire:target="resetFilters"><span
                                class="spinner-border spinner-border-sm me-1"></span>{{ __('messages.resetting') }}</span>
                        </button>
                    </div>

                    @if ($search !== '' || !is_null($game_id) || $min_price !== '' || $max_price !== '')
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-body-secondary mb-3">
                            <span class="fw-semibold">{{ __('messages.active_filters') }}:</span>
                            @if ($search !== '')
                                <span class="badge bg-primary-subtle text-primary">“{{ $search }}”</span>
                            @endif
                            @if (!is_null($game_id))
                                <span class="badge bg-primary-subtle text-primary">{{ $games->firstWhere('id', $game_id)?->name }}</span>
                            @endif
                            @if ($min_price !== '' || $max_price !== '')
                                <span class="badge bg-primary-subtle text-primary">
                                    {{ __('messages.price_range') }}:
                                    {{ $min_price !== '' ? number_format($min_price) : '0' }}–
                                    {{ $max_price !== '' ? number_format($max_price) : '∞' }} LKR
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
        </div>

        {{-- Safety Notice Banner --}}
        <div class="alert alert-warning border-0 shadow-sm small d-flex align-items-start gap-2 mb-4">
            <i class="bi bi-shield-exclamation fs-5"></i>
            <div>
                <strong>{{ __('messages.safety_title') }}:</strong> {{ __('messages.safety_text') }}
            </div>
        </div>

        {{-- Listings Grid --}}
        <div class="position-relative">
            <div wire:loading.flex wire:target="search,game_id,min_price,max_price,selectGame,resetFilters"
                class="gm-loading-overlay position-absolute top-0 start-0 w-100 h-100 align-items-center justify-content-center bg-body bg-opacity-75 rounded-3">
                <span class="spinner-border text-primary" role="status" aria-label="{{ __('messages.loading') }}"></span>
            </div>
            <div class="row row-cols-2 row-cols-sm-2 row-cols-lg-4 g-2 g-sm-3 gm-market-grid">
            @forelse ($posts as $post)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 game-card position-relative bg-body">
                        @if ($post->is_featured)
                            <span class="badge bg-warning-subtle text-warning-emphasis position-absolute top-0 start-0 m-2 shadow-sm">
                                <i class="bi bi-star-fill me-1"></i>{{ __('messages.featured') }}
                            </span>
                        @endif

                        @php
                            $thumbnail =
                                $post->images[0] ??
                                'https://placehold.co/600x400?text=' . urlencode($post->game->name ?? 'Game');
                        @endphp
                        <div class="ratio ratio-4x3 gm-card-img rounded-top-4">
                            <img src="{{ $thumbnail }}" class="card-img-top object-fit-cover"
                                alt="{{ $post->title }}">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-primary-subtle text-primary small">{{ $post->game->name }}</span>
                                @if ($post->game_attribute_value)
                                    <span class="small text-body-secondary">{{ $post->game_attribute_value }}</span>
                                @endif
                            </div>

                            <h6 class="card-title fw-bold mb-2" title="{{ $post->title }}">
                                {{ $post->title }}
                            </h6>

                            <div class="fs-5 fw-bold text-success mb-3">
                                Rs. {{ number_format($post->price_lkr) }}
                            </div>

                            <div class="mt-auto d-grid gap-2">
                                <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>{{ __('messages.view_details') }}
                                </a>
                                <a href="{{ $post->whatsapp_link }}" target="_blank" class="btn btn-success btn-sm">
                                    <i class="bi bi-whatsapp me-1"></i>{{ __('messages.chat_whatsapp') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm text-center py-5">
                        <div class="card-body">
                            <i class="bi bi-controller fs-1 text-body-secondary mb-3 d-block"></i>
                            <p class="text-body-secondary mb-3">{{ __('messages.no_posts') }}</p>
                            <p class="small text-body-secondary mb-3">{{ __('messages.empty_filter_help') }}</p>
                            <button wire:click="resetFilters" wire:target="resetFilters" wire:loading.attr="disabled"
                                wire:loading.class="opacity-75 cursor-wait" class="btn btn-primary btn-sm">
                                {{ __('messages.reset_filters') }}
                            </button>
                        </div>
                    </div>
                </div>
            @endforelse
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $posts->links() }}
        </div>
    </div>
</div>
