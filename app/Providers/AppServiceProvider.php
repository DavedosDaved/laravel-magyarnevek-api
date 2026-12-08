<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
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
        Http::macro('api', function () {
            $headers = [
                'Accept' => 'application/json',
                'x-client-id' => config('services.api.client_id'),
                'x-api-key' => config('services.api.key'),
            ];

            // Az API az Origin fejlécet az engedélyezett domainekkel veti össze.
            // Csak akkor küldjük, ha az .env-ben megadtad az API_ORIGIN értékét.
            if ($origin = config('services.api.origin')) {
                $headers['Origin'] = $origin;
            }

            return Http::withHeaders($headers)
                ->baseUrl(config('services.api.base_uri'));
        });
    }
}
