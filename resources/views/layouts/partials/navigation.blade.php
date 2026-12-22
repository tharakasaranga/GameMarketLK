<div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 w-100">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm touch-target">
        <i class="bi bi-house-door me-1"></i>{{ __('messages.home') }}
    </a>
    @auth
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm touch-target">
                <i class="bi bi-shield-lock me-1"></i>Admin
            </a>
        @endif
        <a href="{{ route('user.posts') }}" class="btn btn-primary btn-sm touch-target">
            <i class="bi bi-plus-circle me-1"></i>My Posts
        </a>
        <a href="{{ route('user.wallet') }}"
            class="btn btn-warning-subtle text-warning-emphasis btn-sm touch-target">
            <i class="bi bi-coin me-1"></i>{{ __('messages.credits') }}: {{ auth()->user()->credits }}
        </a>
        <span class="text-body-secondary small px-2">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" class="d-grid">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm touch-target">
                {{ __('messages.logout') }}
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm touch-target">
            {{ __('messages.login') }}
        </a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm touch-target">
            {{ __('messages.register') }}
        </a>
    @endauth
</div>
