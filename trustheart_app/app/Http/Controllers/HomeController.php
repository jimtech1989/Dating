<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\User;
use App\Services\Fx\FxRateService;
use App\Services\Geo\GeoIpService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request, GeoIpService $geo, FxRateService $fx)
    {
        $currency = $geo->currencyFor($request->ip(), $request->cookie('currency'));

        $popularMembers = User::query()
            ->where('is_banned', false)
            ->whereHas('photos')
            ->whereHas('profile', fn ($q) => $q->where('visibility', '!=', 'hidden'))
            ->with(['photos', 'profile'])
            ->inRandomOrder()
            ->limit(12)
            ->get();

        $packages = Package::query()->active()->limit(4)->get()->map(function (Package $package) use ($fx, $currency) {
            $converted = $fx->convertFromKes((float) $package->price_kes, $currency);

            return $package->setAttribute('display_price', $converted['amount'])
                ->setAttribute('display_currency', $converted['currency'])
                ->setAttribute('fx_rate', $converted['rate']);
        });

        return view('home', [
            'popularMembers' => $popularMembers,
            'packages' => $packages,
            'currency' => $currency,
        ]);
    }
}
