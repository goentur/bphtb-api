<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter as FacadesRateLimiter;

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
        FacadesRateLimiter::for('bpn-api', function (Request $request) {
            return Limit::perMinute(25)->by($request->ip());
        });
        RateLimiter::for('verifikasi-wa', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
