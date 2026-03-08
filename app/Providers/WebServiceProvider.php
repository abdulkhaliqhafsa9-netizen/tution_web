<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class WebServiceProvider extends ServiceProvider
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
        // Ye logic 'weblayout' aur uske child pages ko website ki basic info bhejega
        View::composer('layouts.weblayout', function ($view) {
            $view->with('site_name', 'Mentor Tutor Academy');
            $view->with('contact_email', 'info@mentor.com');
        });
    }
}
