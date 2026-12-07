<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(6)->by($request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        // The app is served from a sub-folder (https://buddylocation.com/admin).
        // `$appBase` is that folder ("/admin", or "" when served from a domain root,
        // e.g. `php artisan serve`) so views can build root-relative URLs correctly.
        View::composer('*', function ($view) {
            $view->with('appBase', rtrim(request()->getBasePath(), '/'));
        });
    }
}
