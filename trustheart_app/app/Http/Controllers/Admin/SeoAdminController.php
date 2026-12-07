<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoGlobal;
use App\Models\SeoPage;
use App\Services\Media\MediaService;
use App\Support\AuditEvents;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * SEO console (F-SEO8-001…050): global SEO rows and per-page rows per tenant,
 * with media upload for OG images (never URL text inputs).
 */
class SeoAdminController extends Controller
{
    public function __construct(private MediaService $media)
    {
    }

    public function index()
    {
        return view('admin.seo.index', [
            'globals' => SeoGlobal::query()->orderBy('key')->paginate(40),
            'pages' => SeoPage::query()->orderBy('slug')->paginate(40),
        ]);
    }

    public function updateGlobal(Request $request, SeoGlobal $seoGlobal): RedirectResponse
    {
        $data = $request->validate([
            'value' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($request->hasFile('media')) {
            $media = $this->media->store($request->file('media'), $data['value'] ?? 'SEO image');
            $data['media_id'] = $media->id;
        }

        $seoGlobal->update($data);

        activity(AuditEvents::SETTING_UPDATED, $seoGlobal, ['meta' => ['key' => $seoGlobal->key]]);

        return back()->with('status', 'SEO setting updated.');
    }

    public function storePage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:180'],
            'locale' => ['required', 'string', 'max:5'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:500'],
            'canonical' => ['nullable', 'url', 'max:300'],
            'noindex' => ['sometimes', 'boolean'],
        ]);

        SeoPage::query()->updateOrCreate(
            ['tenant_id' => TenantContext::id(), 'slug' => $data['slug'], 'locale' => $data['locale']],
            $data
        );

        activity(AuditEvents::SETTING_UPDATED, null, ['meta' => ['seo_page' => $data['slug']]]);

        return back()->with('status', 'SEO page saved.');
    }

    public function updatePage(Request $request, SeoPage $page): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:500'],
            'canonical' => ['nullable', 'url', 'max:300'],
            'noindex' => ['sometimes', 'boolean'],
            'schema_json' => ['nullable', 'json', 'max:20000'],
        ]);

        if (isset($data['schema_json'])) {
            $data['schema_json'] = json_decode($data['schema_json'], true);
        }

        if ($request->hasFile('og_media')) {
            $media = $this->media->store($request->file('og_media'), $page->title);
            $data['og_media_id'] = $media->id;
        }

        $page->update($data);

        activity(AuditEvents::SETTING_UPDATED, $page, ['meta' => ['slug' => $page->slug]]);

        return back()->with('status', 'SEO page updated.');
    }
}
