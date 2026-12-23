@extends('layouts.app')

@section('title', $dealer->business_name)

@section('content')
    <div class="h-48 bg-gray-200 rounded flex items-center justify-center text-gray-400 mb-4 overflow-hidden">
        @if ($dealer->cover_photo_path)
            <img src="{{ asset('storage/'.$dealer->cover_photo_path) }}" class="h-full w-full object-cover" alt="{{ $dealer->business_name }}">
        @else
            <span class="text-sm">Cover photo coming soon</span>
        @endif
    </div>

    <div class="flex items-center gap-3 mb-1">
        @if ($dealer->logo_path)
            <img src="{{ asset('storage/'.$dealer->logo_path) }}" class="h-12 w-12 rounded-full object-cover border" alt="logo">
        @endif
        <h1 class="text-2xl font-bold">{{ $dealer->business_name }}</h1>
    </div>
    <p class="text-gray-500 mb-1">{{ $dealer->location }}</p>
    <p class="mb-4">
        @if ($dealer->is_verified)
            <span class="text-green-600 text-sm">&check; Verified Dealer</span>
        @else
            <span class="text-yellow-600 text-sm">Verification Pending</span>
        @endif
        &middot; Rating: {{ $dealer->averageRating() ?: 'No reviews yet' }}
    </p>
    <p class="text-gray-700 mb-8">{{ $dealer->description }}</p>

    <h2 class="text-xl font-semibold mb-4">Listings</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        @forelse ($dealer->carListings as $listing)
            @include('listings.partials.card', ['listing' => $listing])
        @empty
            <p class="text-gray-500">No active listings.</p>
        @endforelse
    </div>

    <h2 class="text-xl font-semibold mb-4">Reviews</h2>
    @auth
        <form method="POST" action="{{ route('reviews.dealer.store', $dealer) }}" class="mb-6 bg-white border rounded p-4 max-w-lg">
            @csrf
            <label class="block text-sm mb-1">Rating (1-5)</label>
            <input type="number" name="rating" min="1" max="5" class="border rounded px-3 py-2 w-24 mb-2" required>
            <textarea name="comment" rows="2" placeholder="Your review..." class="border rounded px-3 py-2 w-full mb-2"></textarea>
            <button class="bg-blue-700 text-white rounded px-4 py-2 text-sm">Submit Review</button>
        </form>
    @endauth
    <ul class="divide-y bg-white border rounded">
        @forelse ($dealer->reviews as $review)
            <li class="p-3 text-sm">
                <strong>{{ $review->author->name }}</strong> rated {{ $review->rating }}/5
                <p class="text-gray-600">{{ $review->comment }}</p>
            </li>
        @empty
            <li class="p-3 text-sm text-gray-500">No reviews yet.</li>
        @endforelse
    </ul>
@endsection
