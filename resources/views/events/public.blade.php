<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $event->title }} — RSVP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="max-w-2xl w-full bg-white shadow-sm rounded-lg p-6 space-y-4">
        <div>
            <h1 class="text-2xl font-bold mb-1">{{ $event->title }}</h1>
            <p class="text-sm text-gray-600">
                {{ $event->start_at->format('l, F j, Y · H:i') }}
                @if($event->location)
                    · {{ $event->location }}
                @endif
            </p>
        </div>

        @if ($event->description)
            <p class="text-sm text-gray-700 whitespace-pre-line">
                {{ $event->description }}
            </p>
        @endif

        @if (session('status'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 px-4 py-2 rounded text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (! $event->isRsvpOpen())
            <p class="text-sm text-gray-500">
                RSVP is closed for this event.
            </p>
        @else
            <form method="POST" action="{{ route('events.public.rsvp', $event->slug) }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Phone (optional)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded text-sm w-full">
                    Submit RSVP
                </button>
            </form>
        @endif
    </div>
</div>
</body>
</html>
