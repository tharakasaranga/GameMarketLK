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
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg border-bottom sticky-top bg-body-tertiary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <x-application-logo class="d-block" style="height: 2.25rem; width: auto;" />
                <span>{{ __('messages.app_name') }}</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-3 mt-lg-0">

                    {{-- Language Switcher --}}
                    <li class="nav-item dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-translate me-1"></i>
                            @switch(app()->getLocale())
                                @case('si')
                                    සිංහල
                                @break

                                @case('ta')
                                    தமிழ்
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
                    </li>

                    {{-- Light / Dark Mode Toggle --}}
                    <li class="nav-item">
                        <button type="button" id="theme-toggle-btn" class="btn btn-outline-secondary btn-sm"
                            title="Toggle theme">
                            <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
                        </button>
                    </li>

                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm">
                                    <i class="bi bi-shield-lock me-1"></i>Admin
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <span class="badge bg-warning text-dark py-2 px-3">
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
                                    class="btn btn-outline-danger btn-sm">{{ __('messages.logout') }}</button>
                            </form>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user.posts') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>My Posts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user.wallet') }}"
                                class="badge bg-warning text-dark text-decoration-none py-2 px-3">
                                <i class="bi bi-coin me-1"></i>{{ __('messages.credits') }}: {{ auth()->user()->credits }}
                                (+)
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}"
                                class="btn btn-outline-primary btn-sm">{{ __('messages.login') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}"
                                class="btn btn-primary btn-sm">{{ __('messages.register') }}</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @livewireScripts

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
                        alert(data.message || 'Google login failed.');
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    }
                } catch (error) {
                    console.error('Firebase Google Login Error:', error);
                    alert('Google Sign-In failed: ' + error.message);
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>
</body>

</html>
