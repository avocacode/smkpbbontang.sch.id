<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        Paginator::useTailwind();

        try {
            $landingSetting = \App\Models\LandingSetting::first();
            $schoolContact = \App\Models\SchoolContact::first();
            
            \Illuminate\Support\Facades\View::share('globalLandingSetting', $landingSetting);
            \Illuminate\Support\Facades\View::share('globalSchoolContact', $schoolContact);
        } catch (\Exception $e) {
            // Ignored during migrations or if tables don't exist
        }
    }
}
