<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Event
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('events.update', $event) }}">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Event Title</label>
                        <input type="text" name="title"
                               value="{{ old('title', $event->title) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Description (optional)</label>
                        <textarea name="description"
                                  class="w-full border rounded px-3 py-2 text-sm"
                                  rows="4">{{ old('description', $event->description) }}</textarea>
                    </div>

                    {{-- Location --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Location (optional)</label>
                        <input type="text" name="location"
                               value="{{ old('location', $event->location) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                    </div>

                    {{-- Start Date --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Start Date & Time</label>
                        <input type="datetime-local" name="start_at"
                               value="{{ old('start_at', $event->start_at->format('Y-m-d\TH:i')) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                    </div>

                    {{-- End Date --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">End Date & Time (optional)</label>
                        <input type="datetime-local" name="end_at"
                               value="{{ old('end_at', optional($event->end_at)->format('Y-m-d\TH:i')) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                    </div>

                    {{-- Capacity --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Capacity (optional)</label>
                        <input type="number" name="capacity"
                               value="{{ old('capacity', $event->capacity) }}"
                               class="w-full border rounded px-3 py-2 text-sm"
                               min="1">
                    </div>

                    {{-- RSVP Deadline --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">RSVP Deadline (optional)</label>
                        <input type="datetime-local" name="rsvp_deadline"
                               value="{{ old('rsvp_deadline', optional($event->rsvp_deadline)->format('Y-m-d\TH:i')) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                    </div>

                    {{-- Public toggle --}}
                    <div class="mb-4 flex items-center gap-2">
                        <input type="hidden" name="is_public" value="0">
                        <input type="checkbox" name="is_public" id="is_public" value="1"
                               {{ old('is_public', $event->is_public) ? 'checked' : '' }}
                               class="rounded border-gray-300">
                        <label for="is_public" class="text-sm text-gray-700">
                            Make event public
                        </label>
                    </div>

                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded text-sm">
                        Save Changes
                    </button>

                    <a href="{{ route('events.index') }}"
                       class="ml-3 text-sm text-gray-600 hover:text-gray-800">
                        Cancel
                    </a>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
