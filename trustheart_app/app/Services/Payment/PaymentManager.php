<?php

namespace App\Services\Payment;

use App\Models\Purchase;
use App\Models\Transaction;
use App\Services\Payment\Contracts\PaymentGateway;
use App\Services\Payment\Exceptions\GatewayException;
use App\Services\Payment\Gateways\MpesaGateway;
use App\Services\Payment\Gateways\PaypalGateway;
use App\Services\Payment\Gateways\PesapalGateway;
use App\Services\Payment\Gateways\PaystackGateway;
use App\Services\Payment\Gateways\SnapCashPayGateway;
use App\Services\Payment\Gateways\StripeGateway;
use Illuminate\Support\Facades\App;

/**
 * Resolves gateway implementations, applies priority/fallback and
 * test-mode toggles configured in admin.
 */
class PaymentManager
{
    /** @var array<string, class-string<PaymentGateway>> */
    protected array $drivers = [
        'stripe' => StripeGateway::class,
        'paypal' => PaypalGateway::class,
        'mpesa' => MpesaGateway::class,
        'pesapal' => PesapalGateway::class,
        'paystack' => PaystackGateway::class,
        'snapcashpay' => SnapCashPayGateway::class,
    ];

    public function driver(?string $key = null): PaymentGateway
    {
        $key ??= config('payments.default');

        if (! array_key_exists($key, $this->drivers)) {
            throw new GatewayException("Unknown payment gateway [{$key}].", $key);
        }

        /** @var PaymentGateway $gateway */
        $gateway = App::make($this->drivers[$key]);

        if (! config("payments.gateways.{$key}.enabled", false)) {
            throw new GatewayException("Payment gateway [{$key}] is disabled.", $key);
        }

        return $gateway;
    }

    /** @return array<string, PaymentGateway> */
    public function enabled(): array
    {
        $out = [];

        foreach ($this->drivers as $key => $class) {
            if (config("payments.gateways.{$key}.enabled", false)) {
                $out[$key] = $this->driver($key);
            }
        }

        return $out;
    }

    /**
     * Charge with automatic fallback down the configured priority list.
     *
     * @param  array<string, mixed>  $options
     */
    public function chargeWithFallback(Purchase $purchase, array $options = []): \App\Services\Payment\DTO\ChargeResult
    {
        $errors = [];

        foreach ((array) config('payments.priority', array_keys($this->drivers)) as $key) {
            if (! config("payments.gateways.{$key}.enabled", false)) {
                continue;
            }

            try {
                $result = $this->driver($key)->charge($purchase, $options);

                if ($result->ok) {
                    $purchase->update(['gateway' => $key]);

                    return $result;
                }

                $errors[$key] = $result->message ?? 'Charge failed.';
            } catch (GatewayException $e) {
                $errors[$key] = $e->getMessage();
            }
        }

        throw new GatewayException('All payment gateways failed: '.json_encode($errors), 'fallback', ['errors' => $errors]);
    }

    public function isConfigured(string $key): bool
    {
        try {
            return $this->driver($key)->isConfigured();
        } catch (GatewayException) {
            return false;
        }
    }

    /**
     * Currency × gateway matrix guard (F-CUR-001…050). Throws when the
     * combination is unsupported so checkout can never quote an invalid pair.
     */
    public function supports(string $currency, string $gateway): bool
    {
        return app(\App\Services\Routing\CountryRouter::class)->supports($currency, $gateway);
    }

    /** @return list<string> */
    public function gatewaysFor(string $currency): array
    {
        return app(\App\Services\Routing\CountryRouter::class)->gatewaysFor($currency);
    }

    /** @return array<string, class-string<PaymentGateway>> */
    public function availableDrivers(): array
    {
        return $this->drivers;
    }

    public function markTransactionFromWebhook(Transaction $transaction, \App\Services\Payment\DTO\WebhookResult $result): void
    {
        $transaction->update([
            'status' => $result->status,
            'gateway_response' => $result->raw,
            'completed_at' => $result->status->isSuccessful() ? now() : null,
        ]);
    }
}
