<?php

namespace App\Services\Fx;

use App\Models\FxRate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * FX rates with provider fetch + caching. Admin sets base prices in KES;
 * every quote stores a rate snapshot alongside the transaction.
 */
class FxRateService
{
    public function rate(string $base, string $quote): float
    {
        if ($base === $quote) {
            return 1.0;
        }

        $cacheKey = "fx:{$base}:{$quote}";

        return (float) Cache::remember($cacheKey, now()->addMinutes(config('trustheart.currency.fx_cache_minutes', 360)), function () use ($base, $quote, $cacheKey) {
            $fresh = $this->fetch($base, $quote);

            if ($fresh !== null) {
                FxRate::query()->create([
                    'base' => $base,
                    'quote' => $quote,
                    'rate' => $fresh,
                    'provider' => config('payments.fx_provider', 'exchangerate-api'),
                    'fetched_at' => now(),
                ]);

                return $fresh;
            }

            // Fall back to the last stored rate (1.0 if none).
            return (float) (FxRate::latestFor($base, $quote)?->rate ?? 1.0);
        });
    }

    protected function fetch(string $base, string $quote): ?float
    {
        $key = (string) config('payments.fx_api_key', env('PAYMENTS_FX_API_KEY'));

        try {
            $response = Http::timeout(10)->get(
                "https://v6.exchangerate-api.com/v6/{$key}/pair/{$base}/{$quote}"
            );

            $rate = $response->json('conversion_rate');

            return $rate !== null ? (float) $rate : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Convert a KES amount to the display currency.
     *
     * @return array{amount: float, currency: string, rate: float}
     */
    public function convertFromKes(float $amountKes, string $currency): array
    {
        $rate = $this->rate('KES', $currency);

        return [
            'amount' => round($amountKes * $rate, 2),
            'currency' => $currency,
            'rate' => $rate,
        ];
    }
}
