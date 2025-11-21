<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function dashboard()
    {
        $events = Event::where('user_id', Auth::id())
            ->latest('start_at')
            ->paginate(10);

        return view('dashboard', compact('events'));
    }

    public function index()
    {
        $events = Event::where('user_id', Auth::id())
            ->latest('start_at')
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $event = Event::create([
            ...$data,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('events.index')
            ->with('status', 'Event created: ' . $event->title);
    }

    public function edit(Event $event)
    {
        $this->authorizeEvent($event);

        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $data = $this->validateData($request, $event->id);

        $event->update($data);

        return redirect()
            ->route('events.index')
            ->with('status', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeEvent($event);

        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('status', 'Event deleted.');
    }

    public function publicShow(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_public', true)
            ->firstOrFail();

        return view('events.public', compact('event'));
    }

    protected function validateData(Request $request, ?int $eventId = null): array
    {
        return $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'location'      => ['nullable', 'string', 'max:255'],
            'start_at'      => ['required', 'date'],
            'end_at'        => ['nullable', 'date', 'after_or_equal:start_at'],
            'capacity'      => ['nullable', 'integer', 'min:1'],
            'rsvp_deadline' => ['nullable', 'date', 'before_or_equal:start_at'],
            'is_public'     => ['boolean'],
        ]);
    }

    protected function authorizeEvent(Event $event): void
    {
        abort_if($event->user_id !== Auth::id(), 403);
    }
}
