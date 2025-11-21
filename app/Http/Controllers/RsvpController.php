<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Rsvp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RsvpController extends Controller
{
    // Organizer view RSVPs
    public function index(Event $event)
    {
        $this->authorizeEvent($event);

        $rsvps = $event->rsvps()->latest()->paginate(20);

        return view('rsvps.index', compact('event', 'rsvps'));
    }

    // Public RSVP submission
    public function storePublic(Request $request, string $slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_public', true)
            ->firstOrFail();

        if (! $event->isRsvpOpen()) {
            return back()->withErrors(['rsvp' => 'RSVP is closed for this event.']);
        }

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        try {
            Rsvp::create([
                ...$data,
                'event_id' => $event->id,
                'status'   => 'pending',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // unique constraint on event+email
            return back()->withErrors([
                'email' => 'You have already RSVP’d for this event with this email.',
            ]);
        }

        return back()->with('status', 'Your RSVP has been received!');
    }

    // Check-in toggle (organizer)
    public function checkIn(Request $request, Rsvp $rsvp)
    {
        $event = $rsvp->event;
        $this->authorizeEvent($event);

        $rsvp->checked_in = ! $rsvp->checked_in;
        $rsvp->save();

        return back()->with('status', 'Check-in status updated.');
    }

    protected function authorizeEvent(Event $event): void
    {
        abort_if($event->user_id !== Auth::id(), 403);
    }
}
