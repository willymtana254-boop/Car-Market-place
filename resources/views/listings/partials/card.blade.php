<a href="{{ route('listings.show', $listing) }}" class="block border rounded-lg overflow-hidden bg-white hover:shadow-lg transition relative">
    @if ($listing->is_verified)
        <span class="absolute top-2 left-2 z-10 bg-green-600 text-white text-xs px-2 py-1 rounded">&check; Verified</span>
    @endif
    <div class="h-40 bg-gray-200 flex items-center justify-center text-gray-400">
        @if ($listing->primaryImage)
            <img src="{{ asset('storage/'.$listing->primaryImage->path) }}" class="h-full w-full object-cover" alt="{{ $listing->title }}">
        @else
            <span class="text-xs">Photo coming soon</span>
        @endif
    </div>
    <div class="p-4">
        <h3 class="font-semibold">{{ $listing->title }}</h3>
        <p class="text-sm text-gray-500">{{ ucfirst($listing->condition) }} &middot; {{ number_format($listing->mileage ?? 0) }} mi</p>
        <p class="text-blue-700 font-bold mt-2">{{ $listing->currency }} {{ number_format($listing->price, 0) }}</p>
        @if ($listing->dealer)
            <p class="text-xs text-gray-400 mt-1">{{ $listing->dealer->business_name }} @if($listing->dealer->is_verified) &check; Verified Dealer @endif</p>
        @endif
    </div>
</a>
