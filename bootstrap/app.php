<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

if (getenv('VERCEL') === '1') {
    $storagePath = '/tmp/storage';
    $app->useStoragePath($storagePath);

    foreach ([
        'framework/cache',
        'framework/views',
        'framework/sessions',
        'app/private',
        'logs',
    ] as $directory) {
        $path = "{$storagePath}/{$directory}";

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
    }
}

return $app;
