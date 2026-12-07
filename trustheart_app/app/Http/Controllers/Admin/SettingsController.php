<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Translation;
use App\Support\AuditEvents;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Settings mega-menu hub (F-SET-001…060): key/value settings and DB
 * translations per tenant, revision-tracked through audits.
 */
class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $group = $request->string('group')->toString();

        $settings = Setting::query()
            ->when($group !== '', fn ($q) => $q->where('group', $group))
            ->orderBy('group')
            ->orderBy('key')
            ->paginate(30)
            ->withQueryString();

        $translations = Translation::query()
            ->orderBy('locale')
            ->orderBy('key')
            ->limit(100)
            ->get();

        return view('admin.settings.index', [
            'settings' => $settings,
            'translations' => $translations,
            'group' => $group,
            'groups' => Setting::query()->select('group')->distinct()->orderBy('group')->pluck('group'),
        ]);
    }

    public function update(Request $request, Setting $setting): RedirectResponse
    {
        $data = $request->validate([
            'value' => ['nullable', 'string', 'max:5000'],
            'public' => ['sometimes', 'boolean'],
        ]);

        $old = $setting->value;
        $setting->update($data);

        activity(AuditEvents::SETTING_UPDATED, $setting, [
            'meta' => ['old' => $old, 'new' => $setting->value, 'tenant' => TenantContext::id()],
        ]);

        return back()->with('status', 'Setting updated.');
    }

    public function storeTranslation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'locale' => ['required', 'string', 'max:5'],
            'key' => ['required', 'string', 'max:150'],
            'value' => ['required', 'string', 'max:5000'],
        ]);

        Translation::query()->updateOrCreate(
            ['tenant_id' => TenantContext::id(), 'locale' => $data['locale'], 'key' => $data['key']],
            ['group' => 'ui', 'value' => $data['value']]
        );

        activity(AuditEvents::SETTING_UPDATED, null, ['meta' => ['translation' => $data['key']]]);

        return back()->with('status', 'Translation saved.');
    }
}
