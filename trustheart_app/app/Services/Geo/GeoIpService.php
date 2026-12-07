<?php

namespace App\Services\Geo;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Lightweight GeoIP (ip-api style lookup with cache). Used for currency
 * detection, timezone prefill and location consistency checks.
 */
class GeoIpService
{
    /** @return array{country: ?string, city: ?string, lat: ?float, lng: ?float, timezone: ?string, currency: ?string} */
    public function lookup(?string $ip = null): array
    {
        $ip ??= request()?->ip();

        if (blank($ip) || in_array($ip, ['127.0.0.1', '::1'], true)) {
            return $this->defaults();
        }

        return Cache::remember("geo:{$ip}", now()->addDay(), function () use ($ip) {
            try {
                $response = Http::timeout(5)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,countryCode,city,lat,lon,timezone,currency',
                ]);

                if (($response->json('status') ?? '') !== 'success') {
                    return $this->defaults();
                }

                return [
                    'country' => $response->json('countryCode'),
                    'city' => $response->json('city'),
                    'lat' => $response->json('lat'),
                    'lng' => $response->json('lon'),
                    'timezone' => $response->json('timezone'),
                    'currency' => $response->json('currency'),
                ];
            } catch (\Throwable) {
                return $this->defaults();
            }
        });
    }

    /** Display currency for the visitor (GeoIP + explicit override). */
    public function currencyFor(?string $ip = null, ?string $override = null): string
    {
        if (filled($override) && array_key_exists($override, config('trustheart.currency.supported', []))) {
            return $override;
        }

        $geo = $this->lookup($ip);

        return $geo['currency']
            ?? config('trustheart.currency.geo_defaults.'.($geo['country'] ?? ''), 'USD');
    }

    /** @return array{country: ?string, city: ?string, lat: ?float, lng: ?float, timezone: ?string, currency: ?string} */
    protected function defaults(): array
    {
        return ['country' => null, 'city' => null, 'lat' => null, 'lng' => null, 'timezone' => null, 'currency' => null];
    }
}
