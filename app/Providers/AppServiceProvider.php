<?php

namespace App\Providers;

use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Percayai proxy Cloudflare (diatur lewat TRUSTED_PROXIES) agar skema
        // HTTPS dan IP client dari X-Forwarded-* terbaca dengan benar.
        $trustedProxies = config('app.trusted_proxies');
        if (!empty($trustedProxies)) {
            TrustProxies::at(
                $trustedProxies === '*'
                    ? '*'
                    : array_map('trim', explode(',', (string) $trustedProxies))
            );
        }
    }
}
