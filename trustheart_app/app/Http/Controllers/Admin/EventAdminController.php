<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Events\EventService;
use Illuminate\Http\RedirectResponse;

/**
 * Events console (F-WC3): calendar, publish, attendance.
 */
class EventAdminController extends Controller
{
    public function __construct(private EventService $events)
    {
    }

    public function index()
    {
        return view('admin.events.index', [
            'events' => Event::query()->withCount(['rsvps' => fn ($q) => $q->where('status', 'going')])
                ->orderBy('starts_at')->paginate(30),
        ]);
    }

    public function publish(Event $event): RedirectResponse
    {
        $this->events->publish($event);

        return back()->with('status', 'Event published: '.$event->title);
    }
}
