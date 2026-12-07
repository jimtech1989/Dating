<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModerationCase;
use App\Services\Moderation\ModerationQueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Moderation operations console (F-WC25): queue, claim-lock and actions.
 */
class ModerationQueueController extends Controller
{
    public function __construct(private ModerationQueueService $queue)
    {
    }

    public function index(Request $request)
    {
        $status = $request->string('status', 'open')->toString();

        return view('admin.moderation.index', [
            'cases' => ModerationCase::query()
                ->when($status !== 'all', fn ($q) => $q->where('status', $status))
                ->orderBy('created_at')
                ->paginate(30),
            'breaching' => $this->queue->breachingSla(),
            'status' => $status,
        ]);
    }

    public function claim(ModerationCase $case): RedirectResponse
    {
        $this->queue->claim($case, request()->user());

        return back()->with('status', 'Case claimed.');
    }

    public function act(Request $request, ModerationCase $case): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:dismiss,warn,remove_content,shadow_ban,temp_ban,perm_ban,escalate'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->queue->act($case, $request->user(), $data['action'], $data['notes'] ?? '');

        return back()->with('status', 'Action applied: '.$data['action']);
    }
}
