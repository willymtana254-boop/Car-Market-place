@extends('layouts.app')

@section('title', $mechanic->business_name ?? 'Mechanic Profile')

@section('content')
    <h1 class="text-2xl font-bold mb-1">{{ $mechanic->business_name ?? 'Independent Mechanic' }}</h1>
    <p class="text-gray-500 mb-1">{{ $mechanic->location }} &middot; {{ $mechanic->years_experience }} yrs experience</p>
    <p class="mb-4">
        @if ($mechanic->is_verified)
            <span class="text-green-600 text-sm">&check; Verified Mechanic</span>
        @else
            <span class="text-yellow-600 text-sm">Verification Pending</span>
        @endif
        &middot; Rating: {{ $mechanic->averageRating() ?: 'No reviews yet' }}
    </p>
    <p class="text-gray-700 mb-8">{{ $mechanic->bio }}</p>

    <h2 class="text-xl font-semibold mb-4">Reviews</h2>
    @auth
        <form method="POST" action="{{ route('reviews.mechanic.store', $mechanic) }}" class="mb-6 bg-white border rounded p-4 max-w-lg">
            @csrf
            <label class="block text-sm mb-1">Rating (1-5)</label>
            <input type="number" name="rating" min="1" max="5" class="border rounded px-3 py-2 w-24 mb-2" required>
            <textarea name="comment" rows="2" placeholder="Your review..." class="border rounded px-3 py-2 w-full mb-2"></textarea>
            <button class="bg-blue-700 text-white rounded px-4 py-2 text-sm">Submit Review</button>
        </form>
    @endauth
    <ul class="divide-y bg-white border rounded">
        @forelse ($mechanic->reviews as $review)
            <li class="p-3 text-sm">
                <strong>{{ $review->author->name }}</strong> rated {{ $review->rating }}/5
                <p class="text-gray-600">{{ $review->comment }}</p>
            </li>
        @empty
            <li class="p-3 text-sm text-gray-500">No reviews yet.</li>
        @endforelse
    </ul>
@endsection
