<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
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
        Paginator::useBootstrapFive();

        if (! $this->app->runningInConsole()) {
            $request = request();
            $host = strtolower((string) $request->getHost());
            $proto = strtolower((string) $request->header('X-Forwarded-Proto', ''));
            $appUrlIsHttps = str_starts_with(strtolower((string) config('app.url')), 'https://');

            $isTunnelOrCloudHost = str_ends_with($host, '.lhr.life')
                || str_ends_with($host, '.localhost.run')
                || str_ends_with($host, '.trycloudflare.com')
                || str_ends_with($host, '.ngrok-free.app')
                || str_ends_with($host, '.ngrok-free.dev')
                || str_ends_with($host, '.ngrok.io')
                || str_ends_with($host, '.loca.lt')
                || str_ends_with($host, '.onrender.com')
                || str_ends_with($host, '.koyeb.app')
                || str_ends_with($host, '.up.railway.app')
                || str_ends_with($host, '.fly.dev')
                || str_ends_with($host, '.hf.space');

            if ($proto === 'https'
                || strtolower((string) $request->header('X-Forwarded-Ssl', '')) === 'on'
                || $request->isSecure()
                || $isTunnelOrCloudHost
                || $appUrlIsHttps
            ) {
                URL::forceScheme('https');
            }
        }
    }
}
