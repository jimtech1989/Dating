<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tenant resolution middleware (F-TEN2-005/006): hostname → tenant before
 * routing. Unknown hosts fall back to the main AMOUR.COM tenant (F-GEO-019).
 */
class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = Tenant::fromHost($request->getHost())
            ?? Tenant::main();

        TenantContext::set($tenant);

        // Share with views: brand name, locale, RTL, currency — zero hardcode.
        view()->share('tenant', $tenant);
        config(['app.name' => $tenant->name]);

        if ($tenant->rtl) {
            app()->setLocale($tenant->default_locale ?: 'ar');
        } elseif ($tenant->default_locale) {
            app()->setLocale($tenant->default_locale);
        }

        return $next($request);
    }
}
