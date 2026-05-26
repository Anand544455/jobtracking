<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;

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
        // 1. Database string length fix (agar migrations mein error aaye)
        Schema::defaultStringLength(191);

        // 2. Global Data Sharing
        // Isse 'appName' variable har blade file mein access ho payega
        View::share('appName', 'DE Case Manager');

        // 3. Admin Sidebar Active State Logic
        // Jab bhi 'admin' folder ke andar ka koi view load hoga, ye data pass karega
        view()->composer('admin.*', function ($view) {
            $view->with('currentUser', auth()->user());
            $view->with('today', now()->format('d M, Y'));
        });
    }
}