<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Services\Support\SupportTicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Support desk console (F-WC27): ticket queue, replies and SLA breach view.
 */
class SupportDeskController extends Controller
{
    public function __construct(private SupportTicketService $support)
    {
    }

    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        return view('admin.support.index', [
            'tickets' => SupportTicket::query()
                ->when($status !== '', fn ($q) => $q->where('status', $status))
                ->orderByDesc('created_at')
                ->paginate(30),
            'breaching' => $this->support->breachingSla(),
            'status' => $status,
        ]);
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        $this->support->reply($ticket, $request->user(), $data['body'], true);

        return back()->with('status', 'Reply sent.');
    }

    public function resolve(SupportTicket $ticket): RedirectResponse
    {
        $this->support->resolve($ticket, 'Resolved from admin console.');

        return back()->with('status', 'Ticket resolved.');
    }
}
