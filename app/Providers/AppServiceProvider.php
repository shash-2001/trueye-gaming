<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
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
        // Every view gets $settings (business info, hours, hero copy).
        // Resolved lazily at render time so artisan commands without a
        // database (e.g. during deploy) don't crash.
        View::composer('*', function ($view) {
            try {
                $view->with('settings', Setting::allAsArray());
            } catch (\Throwable) {
                $view->with('settings', []);
            }
        });
    }
}
