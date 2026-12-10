<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

// Di lingkungan serverless Vercel (filesystem read-only), arahkan storage ke /tmp.
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $tmpStorage = '/tmp/storage';
    foreach ([
        $tmpStorage.'/app',
        $tmpStorage.'/framework/cache/data',
        $tmpStorage.'/framework/sessions',
        $tmpStorage.'/framework/views',
        $tmpStorage.'/logs',
    ] as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }
    $app->useStoragePath($tmpStorage);
}

return $app;

