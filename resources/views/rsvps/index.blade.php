<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            RSVPs — {{ $event->title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- Status Message --}}
            @if (session('status'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Event Info --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">{{ $event->title }}</h3>
                <p class="text-sm text-gray-600">
                    {{ $event->start_at->format('l, F j, Y · H:i') }}
                    @if ($event->location)
                        • {{ $event->location }}
                    @endif
                </p>
            </div>

            {{-- RSVPs Table --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">RSVP List</h3>
                    <a href="{{ $event->public_url }}"
                       target="_blank"
                       class="text-indigo-600 underline text-sm">
                        View Public Page
                    </a>
                </div>

                @if ($rsvps->count())
                    <table class="min-w-full text-sm">
                        <thead>
                        <tr class="border-b text-xs text-gray-500">
                            <th class="py-2 pr-4 text-left">Name</th>
                            <th class="py-2 pr-4 text-left">Email</th>
                            <th class="py-2 pr-4 text-left">Phone</th>
                            <th class="py-2 pr-4 text-left">Status</th>
                            <th class="py-2 pr-4 text-left">Checked In</th>
                            <th class="py-2 text-left">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($rsvps as $rsvp)
                            <tr class="border-b">
                                <td class="py-2 pr-4">
                                    {{ $rsvp->name }}
                                </td>
                                <td class="py-2 pr-4">
                                    {{ $rsvp->email }}
                                </td>
                                <td class="py-2 pr-4">
                                    {{ $rsvp->phone ?? '—' }}
                                </td>
                                <td class="py-2 pr-4">
                                    @php
                                        $color = match($rsvp->status) {
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'confirmed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        };
                                    @endphp

                                    <span class="{{ $color }} px-2 py-1 rounded text-xs">
                                        {{ ucfirst($rsvp->status) }}
                                    </span>
                                </td>
                                <td class="py-2 pr-4">
                                    @if ($rsvp->checked_in)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                            Yes
                                        </span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">
                                            No
                                        </span>
                                    @endif
                                </td>
                                <td class="py-2">
                                    <form method="POST"
                                          action="{{ route('rsvps.check-in', $rsvp) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="text-indigo-600 text-xs underline">
                                            {{ $rsvp->checked_in ? 'Uncheck' : 'Check In' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $rsvps->links() }}
                    </div>
                @else
                    <p class="text-sm text-gray-500">
                        No RSVPs yet.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
