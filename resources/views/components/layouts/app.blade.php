<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <script>
            document.documentElement.setAttribute('data-bs-theme',
                localStorage.getItem('theme') || 'dark');
        </script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet">
        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    </head>
    <body class="d-flex flex-column min-vh-100 bg-body overflow-x-hidden">
        <nav class="navbar border-bottom bg-body-tertiary shadow-sm gm-navbar">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold"
                    href="{{ route('home') }}">
                    <x-application-logo style="height: 2.5rem; width: auto;" />
                    {{ __('messages.app_name') }}
                </a>
                <button type="button" id="theme-toggle-btn"
                    class="btn btn-outline-secondary touch-target ms-auto" aria-label="Toggle color theme">
                    <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
                </button>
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
        <footer class="border-top bg-body-tertiary py-4 mt-5">
            <div class="container text-center small text-body-secondary">
                © {{ date('Y') }} {{ __('messages.app_name') }}
            </div>
        </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const themeToggleBtn = document.getElementById('theme-toggle-btn');
            const themeIcon = document.getElementById('theme-icon');

            function updateThemeIcon(theme) {
                themeIcon.className = theme === 'dark'
                    ? 'bi bi-sun-fill text-warning'
                    : 'bi bi-moon-stars-fill';
            }

            updateThemeIcon(document.documentElement.getAttribute('data-bs-theme'));
            themeToggleBtn.addEventListener('click', () => {
                const next = document.documentElement.getAttribute('data-bs-theme') === 'dark'
                    ? 'light'
                    : 'dark';
                document.documentElement.setAttribute('data-bs-theme', next);
                localStorage.setItem('theme', next);
                updateThemeIcon(next);
            });
        </script>
        <x-global-loading />
    </body>
</html>
