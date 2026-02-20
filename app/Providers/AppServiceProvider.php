<?php

namespace App\Providers;

use App\Services\GeminiService;
use App\Models\Setting;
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
        $this->app->singleton(GeminiService::class, function ($app) {
            return new GeminiService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Check karein ki settings table database mein hai ya nahi
        // Isse migration ke waqt error nahi aayega
        if (Schema::hasTable('settings')) {
            $setting = Setting::first();
            
            // Ye '$globalSetting' variable ab saari blade files mein available hoga
            View::share('globalSetting', $setting);
        }
    }
}