<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trigger;
use App\Support\AuditEvents;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Trigger console (F-TRG-001…160): toggle + edit the 150 seeded events per
 * channel; all content DB-driven with placeholders.
 */
class TriggerAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $channel = $request->string('channel')->toString();

        $triggers = Trigger::query()
            ->when($q !== '', fn ($s) => $s->where('event_key', 'like', "%{$q}%"))
            ->when($channel !== '', fn ($s) => $s->where('channel', $channel))
            ->orderBy('event_key')
            ->paginate(50)
            ->withQueryString();

        return view('admin.triggers.index', compact('triggers', 'q', 'channel'));
    }

    public function update(Request $request, Trigger $trigger): RedirectResponse
    {
        $data = $request->validate([
            'enabled' => ['sometimes', 'boolean'],
            'delay_minutes' => ['sometimes', 'integer', 'min:0', 'max:10080'],
            'content' => ['sometimes', 'array'],
            'content.subject' => ['nullable', 'string', 'max:180'],
            'content.body' => ['nullable', 'string', 'max:4000'],
        ]);

        $before = ['enabled' => $trigger->enabled, 'version' => $trigger->version];

        $trigger->update($data + ['version' => $trigger->version + 1]);

        activity(AuditEvents::SETTING_UPDATED, $trigger, [
            'meta' => ['before' => $before, 'after' => ['enabled' => $trigger->enabled, 'version' => $trigger->version]],
        ]);

        return back()->with('status', 'Trigger updated (v'.$trigger->version.').');
    }

    public function bulkToggle(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'event_key' => ['required', 'string', 'max:80'],
            'enabled' => ['required', 'boolean'],
        ]);

        Trigger::query()->where('event_key', $data['event_key'])
            ->update(['enabled' => (bool) $data['enabled']]);

        activity(AuditEvents::SETTING_UPDATED, null, ['meta' => ['bulk_trigger' => $data]]);

        return back()->with('status', 'Trigger channels updated for '.$data['event_key'].'.');
    }
}
