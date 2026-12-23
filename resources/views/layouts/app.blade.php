<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('messages.app_name') }}</title>
    <meta name="google-site-verification" content="3bamYwePP6qA5LFvKgZJuhX3A3RoIKlMTsKJDA4tHcA" />
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @livewireStyles

</head>

<body
    class="d-flex flex-column min-vh-100 overflow-x-hidden {{ request()->routeIs('posts.show') ? 'has-mobile-action-bar' : '' }}">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg border-bottom sticky-top bg-body-tertiary shadow-sm gm-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <x-application-logo class="d-block" style="height: 2.25rem; width: auto;" />
                <span>{{ __('messages.app_name') }}</span>
            </a>

            <div class="d-none d-lg-flex align-items-center gap-2 ms-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm touch-target dropdown-toggle"
                        data-bs-toggle="dropdown" aria-label="Change language">
                        <i class="bi bi-translate me-1"></i>{{ strtoupper(app()->getLocale()) }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">English</a></li>
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'si') }}">සිංහල</a></li>
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'ta') }}">தமிழ்</a></li>
                    </ul>
                </div>
                <button type="button" data-theme-toggle class="btn btn-outline-secondary btn-sm touch-target"
                    aria-label="Toggle color theme">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                </button>
                @include('layouts.partials.navigation')
            </div>
            <button class="navbar-toggler d-lg-none ms-auto touch-target" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Open navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <div class="offcanvas offcanvas-end bg-body" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="mobileNavLabel">{{ __('messages.app_name') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-3">
            @include('layouts.partials.navigation')
            <div class="border-top pt-3 d-flex flex-wrap gap-2">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary touch-target dropdown-toggle" data-bs-toggle="dropdown"
                        aria-label="Change language">
                        <i class="bi bi-translate me-1"></i>{{ strtoupper(app()->getLocale()) }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">English</a></li>
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'si') }}">සිංහල</a></li>
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'ta') }}">தமிழ்</a></li>
                    </ul>
                </div>
                <button type="button" data-theme-toggle class="btn btn-outline-secondary touch-target"
                    aria-label="Toggle color theme">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                    <span class="ms-1">Theme</span>
                </button>
            </div>
        </div>
    </div>

    @if (\App\Models\Setting::get('maintenance_mode', '0') === '1')
        <div class="alert alert-warning border-0 rounded-0 shadow-sm mb-0 text-center">
            <i class="bi bi-tools me-1"></i>
            {{ __('messages.maintenance_banner') }}
        </div>
    @endif

    <main class="flex-grow-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="border-top bg-body-tertiary py-4 mt-5">
        <div class="container text-center">
            <p class="small text-body-secondary mb-2">
                {{ __('messages.footer_disclaimer') }}
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3 small mb-2">
                <a href="{{ route('pages.terms') }}"
                    class="text-decoration-none text-body-secondary">{{ __('messages.terms') }}</a>
                <a href="{{ route('pages.privacy') }}"
                    class="text-decoration-none text-body-secondary">{{ __('messages.privacy') }}</a>
                <a href="{{ route('pages.disclaimer') }}"
                    class="text-decoration-none text-body-secondary">{{ __('messages.disclaimer') }}</a>
                <a href="{{ route('pages.contact') }}"
                    class="text-decoration-none text-body-secondary">{{ __('messages.contact') }}</a>
            </div>
            <div class="small text-body-secondary">© {{ date('Y') }} {{ __('messages.app_name') }}</div>
        </div>
    </footer>

    <div class="toast-container position-fixed top-0 end-0 p-3 toast-stack" aria-live="polite" aria-atomic="true"
        id="toast-stack"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @livewireScripts

    <script>
        function showToast(type, message) {
            const stack = document.getElementById('toast-stack');
            if (!stack) return;

            const palette = {
                success: ['text-bg-success', 'bi-check-circle-fill'],
                error: ['text-bg-danger', 'bi-x-circle-fill'],
                warning: ['text-bg-warning', 'bi-exclamation-triangle-fill'],
                info: ['text-bg-info', 'bi-info-circle-fill']
            };
            const [colorClass, iconClass] = palette[type] || palette.info;
            const toast = document.createElement('div');
            toast.className = `toast align-items-center border-0 ${colorClass}`;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');
            const flex = document.createElement('div');
            flex.className = 'd-flex';
            const body = document.createElement('div');
            body.className = 'toast-body';
            const icon = document.createElement('i');
            icon.className = `bi ${iconClass} me-2`;
            body.appendChild(icon);
            body.appendChild(document.createTextNode(message));
            const close = document.createElement('button');
            close.type = 'button';
            close.className = 'btn-close btn-close-white me-2 m-auto';
            close.dataset.bsDismiss = 'toast';
            close.setAttribute('aria-label', 'Close');
            flex.append(body, close);
            toast.appendChild(flex);
            stack.appendChild(toast);
            const instance = bootstrap.Toast.getOrCreateInstance(toast, {
                delay: 4200
            });
            instance.show();
            toast.addEventListener('hidden.bs.toast', () => toast.remove());
        }

        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', ({
                type,
                message
            }) => showToast(type, message));
        });

        @if (session('success'))
            showToast('success', @json(session('success')));
        @endif
        @if (session('error'))
            showToast('error', @json(session('error')));
        @endif
        @if (session('report_success'))
            showToast('warning', @json(session('report_success')));
        @endif
    </script>

    {{-- Dark/Light Mode Script --}}
    <script>
        function updateThemeIcon(theme) {
            document.querySelectorAll('[data-theme-icon]').forEach((icon) => {
                icon.className = theme === 'dark' ?
                    'bi bi-sun-fill text-warning' :
                    'bi bi-moon-stars-fill';
            });
        }

        updateThemeIcon(document.documentElement.getAttribute('data-bs-theme'));

        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const current = document.documentElement.getAttribute('data-bs-theme');
                const next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', next);
                localStorage.setItem('theme', next);
                updateThemeIcon(next);
            });
        });
    </script>

    {{-- Firebase Google Login Script --}}
    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
        import {
            getAuth,
            GoogleAuthProvider,
            signInWithPopup
        } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

        const firebaseConfig = {
            apiKey: "{{ config('services.firebase.api_key', env('VITE_FIREBASE_API_KEY')) }}",
            authDomain: "{{ config('services.firebase.auth_domain', env('VITE_FIREBASE_AUTH_DOMAIN')) }}",
            projectId: "{{ config('services.firebase.project_id', env('VITE_FIREBASE_PROJECT_ID')) }}",
            storageBucket: "{{ config('services.firebase.storage_bucket', env('VITE_FIREBASE_STORAGE_BUCKET')) }}",
            messagingSenderId: "{{ config('services.firebase.messaging_sender_id', env('VITE_FIREBASE_MESSAGING_SENDER_ID')) }}",
            appId: "{{ config('services.firebase.app_id', env('VITE_FIREBASE_APP_ID')) }}"
        };

        if (firebaseConfig.apiKey) {
            const app = initializeApp(firebaseConfig);
            const auth = getAuth(app);
            const provider = new GoogleAuthProvider();

            document.addEventListener('click', async (e) => {
                const btn = e.target.closest('#google-login-btn');
                if (!btn) return;

                btn.disabled = true;
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Connecting...';

                try {
                    const result = await signInWithPopup(auth, provider);
                    const user = result.user;
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    const response = await fetch("{{ route('auth.firebase.google') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            name: user.displayName,
                            email: user.email
                        })
                    });

                    const data = await response.json();
                    if (data.success) {
                        window.location.href = data.redirect;
                    } else {
                        showToast('error', data.message || 'Google login failed.');
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    }
                } catch (error) {
                    console.error('Firebase Google Login Error:', error);
                    showToast('error', 'Google Sign-In failed: ' + error.message);
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>
    <x-global-loading />
</body>

</html>
