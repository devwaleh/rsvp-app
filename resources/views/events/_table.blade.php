@if ($events->count())
    <table class="min-w-full text-sm">
        <thead>
        <tr class="border-b text-xs text-gray-500">
            <th class="py-2 pr-4 text-left">Title</th>
            <th class="py-2 pr-4 text-left">Date</th>
            <th class="py-2 pr-4 text-left">Location</th>
            <th class="py-2 pr-4 text-left">RSVPs</th>
            <th class="py-2 pr-4 text-left">Public Link</th>
            <th class="py-2 text-left">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($events as $event)
            <tr class="border-b">
                <td class="py-2 pr-4 font-medium">
                    {{ $event->title }}
                </td>
                <td class="py-2 pr-4">
                    {{ $event->start_at->format('D, M j Y H:i') }}
                </td>
                <td class="py-2 pr-4">
                    {{ $event->location ?? '—' }}
                </td>
                <td class="py-2 pr-4">
                    {{ $event->rsvps()->count() }}
                </td>
                <td class="py-2 pr-4">
                    <a href="{{ $event->public_url }}" target="_blank"
                       class="text-indigo-600 underline text-xs">
                        {{ $event->public_url }}
                    </a>
                </td>
                <td class="py-2 text-xs">
                    <div class="flex gap-2">
                        <a href="{{ route('events.edit', $event) }}" class="text-indigo-600">Edit</a>
                        <a href="{{ route('events.rsvps.index', $event) }}" class="text-gray-700">RSVPs</a>
                        <form method="POST" action="{{ route('events.destroy', $event) }}"
                              onsubmit="return confirm('Delete this event?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $events->links() }}
    </div>
@else
    <p class="text-sm text-gray-500">
        No events yet. Create your first event to start collecting RSVPs.
    </p>
@endif
