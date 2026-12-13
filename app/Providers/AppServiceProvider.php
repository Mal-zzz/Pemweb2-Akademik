<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        Model::preventLazyLoading(! app()->isProduction());

        Paginator::defaultView('pagination::default');

        // Pendaftaran: paling banyak 5 kiriman per menit dari satu alamat IP
        RateLimiter::for('pendaftaran', fn(Request $request) => Limit::perMinute(5)->by($request->ip()));

        // Cek NIM: dibatasi supaya daftar NIM dan nama tidak mudah disedot lewat skrip
        RateLimiter::for('cek-nim', fn(Request $request) => Limit::perMinute(10)->by($request->ip()));

        // API: user yang login dihitung per user (60/menit), tamu per alamat IP (30/menit). Lewat batas: 429
        RateLimiter::for('api', fn(Request $request) => $request->user()
            ? Limit::perMinute(60)->by('user:' . $request->user()->id)
            : Limit::perMinute(30)->by('ip:' . $request->ip()));

        RateLimiter::for('login', fn(Request $request) => Limit::perMinute(5)
            ->by(strtolower((string) $request->input('email')) . '|' . $request->ip()));
    }
}
