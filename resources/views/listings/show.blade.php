@extends('layouts.app')

@section('title', $listing->title)

@section('content')
    <div class="grid md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            <div class="h-72 bg-gray-200 rounded flex items-center justify-center text-gray-400 mb-4">
                @if ($listing->images->isNotEmpty())
                    <img src="{{ asset('storage/'.$listing->images->first()->path) }}" class="h-full w-full object-cover rounded" alt="{{ $listing->title }}">
                @else
                    No Image Available
                @endif
            </div>

            <h1 class="text-3xl font-bold">{{ $listing->title }}</h1>
            <p class="text-gray-500 mb-4">{{ $listing->location }} &middot; {{ ucfirst($listing->condition) }}</p>
            <p class="text-2xl font-bold text-blue-700 mb-6">{{ $listing->currency }} {{ number_format($listing->price, 0) }}</p>

            <div class="grid grid-cols-2 gap-4 text-sm mb-6 bg-white border rounded p-4">
                <div><span class="text-gray-500">Make:</span> {{ $listing->make }}</div>
                <div><span class="text-gray-500">Model:</span> {{ $listing->model }}</div>
                <div><span class="text-gray-500">Year:</span> {{ $listing->year }}</div>
                <div><span class="text-gray-500">Mileage:</span> {{ number_format($listing->mileage ?? 0) }} mi</div>
                <div><span class="text-gray-500">Transmission:</span> {{ ucfirst($listing->transmission ?? '-') }}</div>
                <div><span class="text-gray-500">Fuel:</span> {{ ucfirst($listing->fuel_type ?? '-') }}</div>
                <div><span class="text-gray-500">VIN:</span> {{ $listing->vin ?? 'Not provided' }}</div>
                <div><span class="text-gray-500">Status:</span> {{ ucfirst($listing->status) }}</div>
            </div>

            <h2 class="text-xl font-semibold mb-2">Description</h2>
            <p class="text-gray-700 mb-8">{{ $listing->description ?? 'No description provided.' }}</p>

            <h2 class="text-xl font-semibold mb-2">Vehicle Ownership History</h2>
            @if ($listing->ownershipRecords->isEmpty())
                <p class="text-gray-500 mb-8">No ownership history recorded yet.</p>
            @else
                <ul class="border rounded divide-y bg-white mb-8">
                    @foreach ($listing->ownershipRecords as $record)
                        <li class="p-3 text-sm flex justify-between">
                            <span>{{ ucfirst($record->event_type) }} &mdash; {{ $record->owner_name }}</span>
                            <span class="text-gray-500">{{ $record->owned_from->format('M Y') }}{{ $record->owned_to ? ' - '.$record->owned_to->format('M Y') : ' - present' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
            <a href="{{ route('ownership.index', $listing) }}" class="text-blue-700 text-sm">View full ownership history &rarr;</a>

            @if ($similar->isNotEmpty())
                <h2 class="text-xl font-semibold mt-10 mb-4">Similar Priced Listings</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($similar as $s)
                        @include('listings.partials.card', ['listing' => $s])
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="space-y-4">
            <div class="border rounded p-4 bg-white">
                <h3 class="font-semibold mb-2">Seller</h3>
                <p>{{ $listing->dealer->business_name ?? $listing->seller->name }}</p>
                @if ($listing->dealer && $listing->dealer->is_verified)
                    <p class="text-green-600 text-sm">&check; Verified Dealer</p>
                @endif
                @auth
                    <form method="POST" action="{{ route('inquiries.store', $listing) }}" class="mt-3">
                        @csrf
                        <textarea name="message" rows="3" class="w-full border rounded p-2 text-sm" placeholder="Ask the seller a question..."></textarea>
                        <button class="mt-2 w-full bg-gray-800 text-white rounded py-2 text-sm">Send Inquiry</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-blue-700 text-sm">Login to contact seller</a>
                @endauth
            </div>

            @auth
                <a href="{{ route('financing.create', $listing) }}" class="block text-center bg-blue-700 text-white rounded py-2">Apply for Financing</a>
                <a href="{{ route('insurance.create', $listing) }}" class="block text-center bg-green-700 text-white rounded py-2">Get Insurance Quote</a>
            @else
                <a href="{{ route('login') }}" class="block text-center bg-blue-700 text-white rounded py-2">Login to Apply for Financing</a>
            @endauth
        </aside>
    </div>
@endsection
