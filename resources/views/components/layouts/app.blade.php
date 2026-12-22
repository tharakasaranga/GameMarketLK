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
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet">
        <style>
            html,
            body,
            main {
                overflow-x: hidden;
            }

            @media (max-width: 575.98px) {
                .container {
                    padding-inline: 12px;
                }

                .form-control,
                .form-select {
                    font-size: 16px;
                }

                .touch-target {
                    min-height: 44px;
                    min-width: 44px;
                }
            }

            @media (min-width: 576px) {
                .w-sm-auto {
                    width: auto !important;
                }
            }
        </style>
    </head>
    <body class="d-flex flex-column min-vh-100 bg-body overflow-x-hidden">
        <nav class="navbar border-bottom bg-body-tertiary shadow-sm">
            <div class="container justify-content-center">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold"
                    href="{{ route('home') }}">
                    <x-application-logo style="height: 2.5rem; width: auto;" />
                    {{ __('messages.app_name') }}
                </a>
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
        <x-global-loading />
    </body>
</html>
