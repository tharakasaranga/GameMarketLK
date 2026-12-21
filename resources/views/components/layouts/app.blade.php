<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    </head>
    <body>
        <div style="text-align: center; padding: 1.5rem 1rem 0;">
            <x-application-logo style="height: 5rem; width: auto; max-width: 100%;" />
        </div>
        {{ $slot }}
    </body>
</html>
