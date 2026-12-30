<?php

use Illuminate\Support\Facades\Facade;

// Anything not set here uses the Laravel default.
return [
    'name' => 'ImageHost',
    'version' => '2.0.2',
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'key' => env('APP_KEY') ?: require __DIR__.'/../bootstrap/site_key.php',

    // Short names for use in views.
    'aliases' => Facade::defaultAliases()->merge([
        'Ad' => App\Models\Ad::class,
        'Form' => App\Support\Form::class,
        'Image' => App\Models\Image::class,
        'Like' => App\Models\Like::class,
        'Server' => App\Models\Server::class,
        'Settings' => App\Models\Settings::class,
        'SpamReport' => App\Models\SpamReport::class,
        'User' => App\Models\User::class,
    ])->toArray(),
];
