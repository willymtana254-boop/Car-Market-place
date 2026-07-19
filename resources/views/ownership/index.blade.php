@extends('layouts.app')

@section('title', 'Ownership History')

@section('content')
    <h1 class="text-2xl font-bold mb-2">Ownership History</h1>
    <p class="text-gray-500 mb-6">{{ $listing->title }} &middot; VIN: {{ $listing->vin ?? 'N/A' }}</p>

    <ul class="divide-y bg-white border rounded mb-8">
        @forelse ($records as $record)
            <li class="p-4">
                <p class="font-medium capitalize">{{ $record->event_type }} &mdash; {{ $record->owner_name }}</p>
                <p class="text-sm text-gray-500">
                    {{ $record->owned_from->format('M d, Y') }}
                    {{ $record->owned_to ? ' to '.$record->owned_to->format('M d, Y') : ' - present' }}
                </p>
                @if ($record->notes)
                    <p class="text-sm text-gray-600 mt-1">{{ $record->notes }}</p>
                @endif
            </li>
        @empty
            <li class="p-4 text-gray-500">No ownership records yet.</li>
        @endforelse
    </ul>

    @auth
        @if (auth()->id() === $listing->user_id)
            <h2 class="text-lg font-semibold mb-3">Add Ownership Record</h2>
            <form method="POST" action="{{ route('ownership.store', $listing) }}" class="grid gap-4 bg-white border rounded p-6 max-w-xl">
                @csrf
                <input name="owner_name" placeholder="Owner name" class="border rounded px-3 py-2" required>
                <label class="text-sm">Event type
                    <select name="event_type" class="border rounded px-3 py-2 w-full" required>
                        <option value="registration">Registration</option>
                        <option value="transfer">Transfer</option>
                        <option value="accident">Accident</option>
                        <option value="service">Service</option>
                        <option value="inspection">Inspection</option>
                    </select>
                </label>
                <label class="text-sm">From
                    <input name="owned_from" type="date" class="border rounded px-3 py-2 w-full" required>
                </label>
                <label class="text-sm">To (optional)
                    <input name="owned_to" type="date" class="border rounded px-3 py-2 w-full">
                </label>
                <textarea name="notes" rows="3" placeholder="Notes" class="border rounded px-3 py-2"></textarea>
                <button class="bg-blue-700 text-white rounded py-2">Add Record</button>
            </form>
        @endif
    @endauth
@endsection
