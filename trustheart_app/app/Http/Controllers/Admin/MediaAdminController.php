<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Media;
use App\Services\Media\MediaService;
use App\Support\AuditEvents;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Media library (F-IMG-001…020): upload-only image intake with alt text,
 * storage above webroot, signed URLs and trash/restore.
 */
class MediaAdminController extends Controller
{
    public function __construct(private MediaService $media)
    {
    }

    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        return view('admin.media.index', [
            'media' => Media::query()
                ->when($q !== '', fn ($s) => $s->where('original_name', 'like', "%{$q}%"))
                ->orderByDesc('created_at')
                ->paginate(24),
            'q' => $q,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'alt_text' => ['required', 'string', 'max:180'],
            'caption' => ['nullable', 'string', 'max:300'],
            'credit' => ['nullable', 'string', 'max:120'],
        ]);

        $media = $this->media->store($request->file('file'), $data['alt_text'], [
            'caption' => $data['caption'] ?? null,
            'credit' => $data['credit'] ?? null,
        ]);

        activity(AuditEvents::SETTING_UPDATED, $media, ['meta' => ['action' => 'media_uploaded']]);

        return back()->with('status', 'Image uploaded (ID '.$media->id.').');
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $data = $request->validate([
            'alt_text' => ['sometimes', 'string', 'max:180'],
            'caption' => ['nullable', 'string', 'max:300'],
            'credit' => ['nullable', 'string', 'max:120'],
        ]);

        $media->update($data);

        return back()->with('status', 'Media updated.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        $media->delete(); // soft delete — revision preserved (F-IMG-020)

        activity(AuditEvents::SETTING_UPDATED, $media, ['meta' => ['action' => 'media_trashed']]);

        return back()->with('status', 'Media moved to trash.');
    }

    public function audit()
    {
        return view('admin.media.audit', [
            'logs' => AuditLog::query()->where('event', 'like', '%media%')
                ->orderByDesc('created_at')->paginate(50),
        ]);
    }
}
