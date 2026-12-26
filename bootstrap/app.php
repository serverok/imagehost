<?php

use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\NotInstalled;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\UserAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Symfony\Component\HttpKernel\Exception\HttpException;

// Keep generated files in storage, the only application folder that must be writable.
$_ENV['APP_PACKAGES_CACHE'] ??= 'storage/framework/packages.php';
$_ENV['APP_SERVICES_CACHE'] ??= 'storage/framework/services.php';

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);

        // Passwords must stay as typed, and the tables use empty strings, not NULL.
        $middleware->remove([TrimStrings::class, ConvertEmptyStringsToNull::class]);

        $middleware->alias([
            'active' => UserAuth::class,
            'admin' => AdminAuth::class,
            'not.installed' => NotInstalled::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpException $e) {
            if ($e->getStatusCode() === 419) {
                return response('This page has expired. Please go back, reload it and try again.', 403);
            }
        });
    })
    ->create();

// The web root is the main folder, so the script can be uploaded to public_html.
$app->usePublicPath($app->basePath());

return $app;
