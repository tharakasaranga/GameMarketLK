<div class="container py-4 pb-5 pb-lg-4">
    {{-- Back Button --}}
    <div class="mb-3">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Marketplace
        </a>
    </div>

    <div class="row g-4">
        {{-- Left Column: Screenshot Gallery & Description --}}
        <div class="col-lg-7">
            @php
                $images = !empty($post->images)
                    ? $post->images
                    : ['https://placehold.co/800x500?text=' . urlencode($post->game->name ?? 'Game+Account')];
                $mainImage = $images[$activeImageIndex] ?? $images[0];
            @endphp

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3 bg-body">
                <div class="ratio ratio-16x9 position-relative bg-dark text-center">
                    @if ($post->is_featured)
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 shadow-sm">
                            <i class="bi bi-star-fill me-1"></i>{{ __('messages.featured') }}
                        </span>
                    @endif

                    @if ($post->status->value === \App\Enums\PostStatusEnum::SOLD->value)
                        <span class="badge bg-info position-absolute top-0 end-0 m-3 shadow-sm">
                            SOLD
                        </span>
                    @endif

                    <img src="{{ $mainImage }}" alt="{{ $post->title }}"
                        class="w-100 h-100 object-fit-contain gm-image-zoom">
                </div>

                {{-- Thumbnails --}}
                @if (count($images) > 1)
                    <div class="card-body py-2">
                        <div class="d-flex flex-nowrap gap-2 overflow-auto pb-2 gm-thumbnail-scroll">
                            @foreach ($images as $index => $imgUrl)
                                <img src="{{ $imgUrl }}" wire:click="selectImage({{ $index }})"
                                    alt="Screenshot {{ $index + 1 }}"
                                    class="gm-thumbnail rounded-3 border border-2 {{ $activeImageIndex === $index ? 'border-primary' : 'border-transparent opacity-75' }}">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Description Card --}}
            <div class="card border-0 shadow-sm rounded-4 bg-body">
                <div class="card-header bg-body-tertiary fw-bold">
                    Account Description
                </div>
                <div class="card-body">
                    <p class="gm-description mb-0">{{ $post->description }}</p>
                </div>
            </div>
        </div>

        {{-- Right Column: Price, Specs, WhatsApp CTA, Safety Notice, Report --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-3 bg-body">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-primary-subtle text-primary">{{ $post->game->name }}</span>
                        <span class="badge bg-{{ $post->status->color() }}">{{ $post->status->toString() }}</span>
                    </div>

                    <h4 class="fw-bold mb-2">{{ $post->title }}</h4>

                    <div class="fs-2 fw-bold text-success mb-3">
                        Rs. {{ number_format($post->price_lkr) }}
                    </div>

                    {{-- Key Specs --}}
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="gm-spec-tile rounded-3 p-3 h-100">
                                <i class="bi bi-controller text-primary d-block mb-2"></i>
                                <small class="text-body-secondary d-block">{{ $post->game->attribute_label ?? 'Level / Spec' }}</small>
                                <span class="fw-semibold">{{ $post->game_attribute_value ?: 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gm-spec-tile rounded-3 p-3 h-100">
                                <i class="bi bi-key text-primary d-block mb-2"></i>
                                <small class="text-body-secondary d-block">Login Type</small>
                                <span class="fw-semibold">{{ $post->login_type }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gm-spec-tile rounded-3 p-3 h-100">
                                <i class="bi bi-person text-primary d-block mb-2"></i>
                                <small class="text-body-secondary d-block">Seller</small>
                                <span class="fw-semibold">{{ $post->user->name }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gm-spec-tile rounded-3 p-3 h-100">
                                <i class="bi bi-clock text-primary d-block mb-2"></i>
                                <small class="text-body-secondary d-block">Posted</small>
                                <span class="fw-semibold">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- WhatsApp CTA --}}
                    @if ($post->status->value === \App\Enums\PostStatusEnum::ACTIVE->value)
                        <a href="{{ $post->whatsapp_link }}" target="_blank"
                            class="btn btn-success btn-lg w-100 fw-semibold mb-2">
                            <i class="bi bi-whatsapp me-2"></i>{{ __('messages.chat_whatsapp') }}
                        </a>
                    @else
                        <button class="btn btn-secondary btn-lg w-100 mb-2" disabled>
                            This account is {{ $post->status->toString() }}
                        </button>
                    @endif

                    {{-- Report Button --}}
                    <div class="d-grid mt-2">
                        <button wire:click="reportPost" wire:target="reportPost"
                            wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                            wire:confirm="Are you sure you want to report this post as suspicious or a scam?"
                            class="btn btn-outline-danger btn-sm touch-target" {{ $hasReported ? 'disabled' : '' }}>
                            <span wire:loading.remove wire:target="reportPost">
                                <i class="bi bi-flag me-1"></i>
                                {{ $hasReported ? 'Reported for Review' : 'Report this Post' }}
                            </span>
                            <span wire:loading wire:target="reportPost">
                                <span class="spinner-border spinner-border-sm me-1"></span>Reporting...
                            </span>
                        </button>
                    </div>

                    <div class="gm-mobile-action fixed-bottom d-lg-none border-top bg-body-tertiary shadow-lg px-3 py-2">
                        <div class="container px-0 d-flex align-items-center gap-3">
                            <div class="flex-shrink-0">
                                <small class="d-block text-body-secondary">{{ __('messages.price') }}</small>
                                <strong class="fs-5 text-success">Rs. {{ number_format($post->price_lkr) }}</strong>
                            </div>
                            @if ($post->status->value === \App\Enums\PostStatusEnum::ACTIVE->value)
                                <a href="{{ $post->whatsapp_link }}" target="_blank"
                                    class="btn btn-success flex-grow-1 touch-target fw-semibold">
                                    <i class="bi bi-whatsapp me-1"></i>{{ __('messages.chat_whatsapp') }}
                                </a>
                            @else
                                <button class="btn btn-secondary flex-grow-1 touch-target" disabled>
                                    {{ $post->status->toString() }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mandatory Safety Notice --}}
            <div class="alert alert-warning border-0 shadow-sm small mb-0">
                <div class="fw-bold mb-1">
                    <i class="bi bi-shield-exclamation me-1"></i>{{ __('messages.safety_title') }}
                </div>
                <p class="mb-0">
                    {{ __('messages.safety_text') }}
                </p>
            </div>
        </div>
    </div>
</div>
