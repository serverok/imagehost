<?php

namespace App\Providers;

use App\Support\MailSettings;
use App\Support\PhpMailTransport;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // The mail settings are in the database, read them only when mail is sent.
        $this->app->beforeResolving('mail.manager', fn () => MailSettings::apply());
        $this->app->resolving('mail.manager', fn ($manager) => $manager->extend('mail', fn () => new PhpMailTransport));
    }

    public function boot(): void
    {
        Paginator::useBootstrapThree();
    }
}
