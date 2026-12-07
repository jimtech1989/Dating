<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Package;
use App\Models\Purchase;
use App\Services\Fx\FxRateService;
use App\Services\Geo\GeoIpService;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /** Pricing page: KES base prices converted with an FX snapshot. */
    public function packages(Request $request, GeoIpService $geo, FxRateService $fx)
    {
        $currency = $geo->currencyFor($request->ip(), $request->input('currency', $request->cookie('currency')));

        $packages = Package::query()->active()->get()->map(function (Package $package) use ($fx, $currency) {
            $converted = $fx->convertFromKes((float) $package->price_kes, $currency);

            return $package
                ->setAttribute('display_price', $converted['amount'])
                ->setAttribute('display_currency', $converted['currency'])
                ->setAttribute('fx_rate', $converted['rate']);
        });

        return view('payments.packages', ['packages' => $packages, 'currency' => $currency]);
    }

    /** Start checkout on the chosen (or fallback) gateway. */
    public function checkout(Request $request, Package $package, PaymentManager $payments, GeoIpService $geo, FxRateService $fx)
    {
        $request->validate([
            'gateway' => 'nullable|string',
            'phone' => 'nullable|string|max:32',
            'coupon' => 'nullable|string|max:64',
        ]);

        $currency = $geo->currencyFor($request->ip(), $request->input('currency'));
        $converted = $fx->convertFromKes((float) $package->price_kes, $currency);

        $discount = 0.0;
        if ($request->filled('coupon')) {
            $coupon = Coupon::query()->where('code', $request->input('coupon'))->first();
            if ($coupon !== null && $coupon->isValid()) {
                $discount = (float) $package->price_kes - $coupon->applyTo((float) $package->price_kes);
                $coupon->increment('used_count');
            }
        }

        $purchase = Purchase::query()->create([
            'user_id' => $request->user()->id,
            'package_id' => $package->id,
            'coupon_id' => $coupon->id ?? null,
            'amount_kes' => (float) $package->price_kes - $discount,
            'amount_charged' => round($converted['amount'] * (1 - $discount / max(1, (float) $package->price_kes)), 2),
            'currency' => $converted['currency'],
            'fx_rate' => $converted['rate'],
            'gateway' => $request->input('gateway'),
            'status' => 'pending',
            'idempotency_key' => (string) Str::uuid(),
            'coupon_discount_kes' => $discount,
        ]);

        $result = $request->filled('gateway')
            ? $payments->driver($request->input('gateway'))->charge($purchase, ['phone' => $request->input('phone')])
            : $payments->chargeWithFallback($purchase, ['phone' => $request->input('phone')]);

        if (! $result->ok) {
            return back()->withErrors(['payment' => $result->message ?? 'Payment could not be started.']);
        }

        return $result->redirectUrl !== null
            ? redirect()->away($result->redirectUrl)
            : view('payments.pending', ['purchase' => $purchase, 'charge' => $result->toArray()]);
    }

    public function return(Request $request)
    {
        return view('payments.return', ['status' => $request->input('status', 'processing')]);
    }

    public function cancel()
    {
        return view('payments.cancel');
    }

    /** PDF invoice for a completed purchase. */
    public function invoice(Request $request, Purchase $purchase)
    {
        abort_unless($purchase->user_id === $request->user()->id || $request->user()->hasRole('admin'), 403);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('payments.invoice-pdf', ['purchase' => $purchase->load('package')]);

        return $pdf->download('LoveConnect-Invoice-'.$purchase->id.'.pdf');
    }

    public function validateCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::query()->where('code', $request->input('code'))->first();

        return response()->json([
            'valid' => $coupon !== null && $coupon->isValid(),
            'type' => $coupon?->type,
            'value' => $coupon?->value,
        ]);
    }
}
