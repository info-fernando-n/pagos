<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        if (!$this->app->runningInConsole()) {
            $host = request()->getHost();
            $forwardedProto = request()->header('x-forwarded-proto');

            if (request()->isSecure() || $forwardedProto === 'https' || str_contains($host, 'ngrok')) {
                URL::forceScheme('https');
            }
        }
     }
}
