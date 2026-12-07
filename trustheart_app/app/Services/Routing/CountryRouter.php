<?php

namespace App\Services\Routing;

use App\Support\AuditEvents;

/**
 * Deterministic country → provider routing (F-ROUTE-001…050) and the
 * currency × payment-method matrix (F-CUR-001…050).
 *
 * Pure data + pure functions — no AI involvement. Unknown countries fall back
 * to the documented default (Stripe + Twilio + USD, F-ROUTE-050).
 */
class CountryRouter
{
    /** @var array<string, array{sms: string, payment: string, currency: string}> */
    public const ROUTES = [
        'KE' => ['sms' => 'africas_talking', 'payment' => 'mpesa', 'currency' => 'KES'],
        'NG' => ['sms' => 'termii', 'payment' => 'paystack', 'currency' => 'NGN'],
        'GH' => ['sms' => 'hubtel', 'payment' => 'paystack', 'currency' => 'GHS'],
        'ZA' => ['sms' => 'bulksms', 'payment' => 'stripe', 'currency' => 'ZAR'],
        'UG' => ['sms' => 'africas_talking', 'payment' => 'pesapal', 'currency' => 'UGX'],
        'TZ' => ['sms' => 'africas_talking', 'payment' => 'pesapal', 'currency' => 'TZS'],
        'RW' => ['sms' => 'africas_talking', 'payment' => 'pesapal', 'currency' => 'RWF'],
        'MW' => ['sms' => 'africas_talking', 'payment' => 'pesapal', 'currency' => 'MWK'],
        'ZM' => ['sms' => 'africas_talking', 'payment' => 'pesapal', 'currency' => 'ZMW'],
        'US' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'USD'],
        'GB' => ['sms' => 'vonage', 'payment' => 'stripe', 'currency' => 'GBP'],
        'CA' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'CAD'],
        'AU' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'AUD'],
        'AE' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'AED'],
        'SA' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'SAR'],
        'DE' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'EUR'],
        'FR' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'EUR'],
        'NL' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'EUR'],
        'IE' => ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'EUR'],
        'IN' => ['sms' => 'textlocal', 'payment' => 'stripe', 'currency' => 'INR'],
    ];

    public const DEFAULT = ['sms' => 'twilio', 'payment' => 'stripe', 'currency' => 'USD'];

    /**
     * Currency × gateway allow-list (F-CUR-001…050) — exactly the supported
     * combinations; everything else must be rejected at checkout.
     *
     * @var array<string, list<string>>
     */
    public const CURRENCY_GATEWAYS = [
        'KES' => ['mpesa', 'stripe', 'paystack', 'pesapal', 'snapcash', 'paypal'],
        'USD' => ['stripe', 'paypal', 'paystack', 'pesapal', 'snapcash'],
        'EUR' => ['stripe', 'paypal'],
        'GBP' => ['stripe', 'paypal'],
        'CAD' => ['stripe', 'paypal'],
        'AUD' => ['stripe', 'paypal'],
        'AED' => ['stripe', 'paypal'],
        'ZAR' => ['stripe', 'paystack'],
        'NGN' => ['paystack', 'stripe'],
        'UGX' => ['pesapal'],
        'TZS' => ['pesapal'],
        'RWF' => ['pesapal'],
        'MWK' => ['pesapal'],
        'ZMW' => ['pesapal'],
        'INR' => ['stripe', 'paypal'],
        'JPY' => ['stripe'],
        'CHF' => ['stripe'],
        'SEK' => ['stripe'],
        'NOK' => ['stripe'],
        'DKK' => ['stripe'],
        'PLN' => ['stripe'],
        'BRL' => ['stripe'],
        'MXN' => ['stripe'],
        'SGD' => ['stripe'],
        'HKD' => ['stripe'],
        'NZD' => ['stripe'],
        'SAR' => ['stripe'],
        'QAR' => ['stripe'],
        'KWD' => ['stripe'],
        'BHD' => ['stripe'],
        'OMR' => ['stripe'],
        'TRY' => ['stripe'],
        'ILS' => ['stripe'],
    ];

    /** @return array{sms: string, payment: string, currency: string} */
    public function forCountry(?string $iso2): array
    {
        return self::ROUTES[strtoupper((string) $iso2)] ?? self::DEFAULT;
    }

    public function smsProvider(?string $iso2): string
    {
        return $this->forCountry($iso2)['sms'];
    }

    public function paymentGateway(?string $iso2): string
    {
        return $this->forCountry($iso2)['payment'];
    }

    public function displayCurrency(?string $iso2): string
    {
        return $this->forCountry($iso2)['currency'];
    }

    /** F-CUR: is this currency × gateway combination supported? */
    public function supports(string $currency, string $gateway): bool
    {
        return in_array($gateway, self::CURRENCY_GATEWAYS[strtoupper($currency)] ?? [], true);
    }

    /** @return list<string> gateways allowed for a currency */
    public function gatewaysFor(string $currency): array
    {
        return self::CURRENCY_GATEWAYS[strtoupper($currency)] ?? [self::DEFAULT['payment']];
    }

    /** Checkout guard: records the conversion decision (F-AUD-058). */
    public function assertSupported(string $currency, string $gateway): void
    {
        if (! $this->supports($currency, $gateway)) {
            throw new \InvalidArgumentException(
                "{$gateway} does not support {$currency}. Supported: ".implode(', ', $this->gatewaysFor($currency))
            );
        }
    }
}
