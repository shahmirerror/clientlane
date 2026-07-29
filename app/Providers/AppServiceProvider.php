<?php

namespace App\Providers;

use App\Providers\Filament\FilamentNavigationProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->singleton(
            FilamentNavigationProvider::class,
            FilamentNavigationProvider::class
        );
    }
}
