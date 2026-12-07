<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Tenant;
use App\Support\AuditEvents;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Tenant management (F-TEN2-001…060): create/edit tenants, per-tenant
 * branding and settings — super-admin scope sees all tenants.
 */
class TenantAdminController extends Controller
{
    public function index()
    {
        return view('admin.tenants.index', [
            'tenants' => Tenant::query()->orderBy('host')->paginate(30),
            'currentId' => TenantContext::id(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'host' => ['required', 'string', 'max:150', 'unique:tenants,host'],
            'name' => ['required', 'string', 'max:120'],
            'brand_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'locale' => ['required', 'string', 'max:5'],
            'base_currency' => ['required', 'string', 'max:3'],
            'region' => ['required', 'string', 'max:40'],
            'theme' => ['nullable', 'string', 'max:40'],
            'analytics_id' => ['nullable', 'string', 'max:80'],
        ]);

        $tenant = Tenant::query()->create($data + ['settings' => [], 'branding' => [], 'active' => true]);

        activity(AuditEvents::TENANT_CREATED, $tenant);

        return back()->with('status', 'Tenant created: '.$tenant->host);
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:120'],
            'brand_name' => ['sometimes', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'locale' => ['sometimes', 'string', 'max:5'],
            'rtl' => ['sometimes', 'boolean'],
            'base_currency' => ['sometimes', 'string', 'max:3'],
            'active' => ['sometimes', 'boolean'],
        ]);

        $tenant->update($data);

        activity(AuditEvents::SETTING_UPDATED, $tenant, ['meta' => ['tenant_fields' => array_keys($data)]]);

        return back()->with('status', 'Tenant updated.');
    }

    public function auditLog(Tenant $tenant)
    {
        return view('admin.tenants.audit', [
            'tenant' => $tenant,
            'logs' => AuditLog::query()->where('subject_type', Tenant::class)
                ->where('subject_id', $tenant->id)
                ->orderByDesc('created_at')
                ->paginate(50),
        ]);
    }
}
