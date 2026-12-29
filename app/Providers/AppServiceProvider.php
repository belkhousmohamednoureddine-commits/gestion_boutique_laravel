<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // messages de validation en français
        app()->setLocale('fr');

        // pagination avec le style Bootstrap
        Paginator::useBootstrapFive();
    }
}
