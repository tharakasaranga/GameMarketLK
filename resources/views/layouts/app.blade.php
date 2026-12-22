<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('messages.app_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @livewireStyles

    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        }

        [data-bs-theme="dark"] .hero-gradient {
            background: linear-gradient(135deg, #1a1f36 0%, #3b1d5e 100%);
        }

        .game-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .game-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 .5rem 1.25rem rgba(0, 0, 0, 0.15) !important;
        }

        .admin-kpi {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .admin-kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1.25rem rgba(0, 0, 0, 0.12) !important;
        }

        .focus-ring:focus-visible,
        .btn:focus-visible,
        .form-control:focus-visible,
        .form-select:focus-visible {
            box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
        }

        .toast-stack {
            z-index: 1090;
            top: 72px !important;
        }

        .category-scroll {
            scrollbar-width: thin;
        }

        .mobile-action-bar {
            z-index: 1040;
        }

        html,
        body,
        main {
            overflow-x: hidden;
        }

        main {
            min-width: 0;
        }

        .navbar .nav-item > .btn,
        .navbar .nav-item > form .btn {
            width: 100%;
        }

        @media (max-width: 575.98px) {
            .touch-target {
                min-height: 44px;
                min-width: 44px;
            }

            .container {
                padding-inline: 12px;
            }

            .form-control,
            .form-select {
                font-size: 16px;
            }

            .toast-stack {
                top: 64px !important;
                left: 12px !important;
                right: 12px !important;
            }

            .toast-stack .toast {
                width: 100%;
            }


        }

        @media (min-width: 992px) {
            .navbar .nav-item > .btn,
            .navbar .nav-item > form .btn {
                width: auto;
            }
        }

        @media (max-width: 991.98px) {
            body.has-mobile-action-bar {
                padding-bottom: 92px;
            }

            .toast-stack {
                top: 72px !important;
            }
        }

        @media (min-width: 576px) {
            .w-sm-auto {
                width: auto !important;
            }
        }

        @media (min-width: 768px) {
            .w-md-auto {
                width: auto !important;
            }
        }
    </style>
</head>

<body
    class="d-flex flex-column min-vh-100 overflow-x-hidden {{ request()->routeIs('posts.show') ? 'has-mobile-action-bar' : '' }}">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg border-bottom sticky-top bg-body-tertiary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <x-application-logo class="d-block" style="height: 2.25rem; width: auto;" />
                <span>{{ __('messages.app_name') }}</span>
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm touch-target dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Change language">
                        <i class="bi bi-translate me-1"></i>
                        @switch(app()->getLocale())
                            @case('si')
                                සිං
                            @break
                            @case('ta')
                                த
                            @break
                            @default
                                EN
                        @endswitch
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                                href="{{ route('lang.switch', 'en') }}">English</a></li>
                        <li><a class="dropdown-item {{ app()->getLocale() === 'si' ? 'active' : '' }}"
                                href="{{ route('lang.switch', 'si') }}">සිංහල</a></li>
                        <li><a class="dropdown-item {{ app()->getLocale() === 'ta' ? 'active' : '' }}"
                                href="{{ route('lang.switch', 'ta') }}">தமிழ்</a></li>
                    </ul>
                </div>

                <button type="button" id="theme-toggle-btn"
                    class="btn btn-outline-secondary btn-sm touch-target" title="Toggle theme"
                    aria-label="Toggle color theme">
                    <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
                </button>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-3 mt-lg-0">

                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm touch-target">
                                    <i class="bi bi-shield-lock me-1"></i>Admin
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <span class="badge bg-warning-subtle text-warning-emphasis py-2 px-3">
                                <i class="bi bi-coin me-1"></i>{{ __('messages.credits') }}: {{ auth()->user()->credits }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link small fw-semibold">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}"
                                onsubmit="const button = this.querySelector('button[type=submit]'); button.disabled = true; button.innerHTML = '<span class=&quot;spinner-border spinner-border-sm me-1&quot; aria-hidden=&quot;true&quot;></span>Loading...';">
                                @csrf
                                <button type="submit"
                                    class="btn btn-outline-danger btn-sm touch-target">{{ __('messages.logout') }}</button>
                            </form>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user.posts') }}" class="btn btn-primary btn-sm touch-target">
                                <i class="bi bi-plus-circle me-1"></i>My Posts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user.wallet') }}"
                                class="badge bg-warning-subtle text-warning-emphasis text-decoration-none py-2 px-3">
                                <i class="bi bi-coin me-1"></i>{{ __('messages.credits') }}:
                                {{ auth()->user()->credits }} (+)
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}"
                                class="btn btn-outline-primary btn-sm touch-target">{{ __('messages.login') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}"
                                class="btn btn-primary btn-sm touch-target">{{ __('messages.register') }}</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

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

    <div class="toast-container position-fixed top-0 end-0 p-3 toast-stack" aria-live="polite"
        aria-atomic="true" id="toast-stack"></div>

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
        const themeToggleBtn = document.getElementById('theme-toggle-btn');
        const themeIcon = document.getElementById('theme-icon');

        function updateThemeIcon(theme) {
            if (theme === 'dark') {
                themeIcon.className = 'bi bi-sun-fill text-warning';
            } else {
                themeIcon.className = 'bi bi-moon-stars-fill';
            }
        }

        updateThemeIcon(document.documentElement.getAttribute('data-bs-theme'));

        themeToggleBtn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-bs-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('theme', next);
            updateThemeIcon(next);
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
