@extends('layouts.app')

@section('title', 'Verified Dealers')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Dealers</h1>
        <a href="{{ route('dealers.create') }}" class="text-blue-700 text-sm">Register as a dealer &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($dealers as $dealer)
            <a href="{{ route('dealers.show', $dealer) }}" class="block border rounded-lg bg-white overflow-hidden hover:shadow-lg transition">
                <div class="h-28 bg-gray-200 flex items-center justify-center text-gray-400 text-xs">
                    @if ($dealer->cover_photo_path)
                        <img src="{{ asset('storage/'.$dealer->cover_photo_path) }}" class="h-full w-full object-cover" alt="{{ $dealer->business_name }}">
                    @else
                        Cover photo coming soon
                    @endif
                </div>
                <div class="p-4">
                    <div class="flex items-center gap-2">
                        @if ($dealer->logo_path)
                            <img src="{{ asset('storage/'.$dealer->logo_path) }}" class="h-8 w-8 rounded-full object-cover" alt="logo">
                        @endif
                        <h3 class="font-semibold">{{ $dealer->business_name }}</h3>
                    </div>
                    <p class="text-sm text-gray-500">{{ $dealer->location }}</p>
                    <p class="text-sm mt-2">{{ $dealer->car_listings_count }} listings</p>
                    @if ($dealer->is_verified)
                        <span class="inline-block mt-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded">&check; Verified</span>
                    @else
                        <span class="inline-block mt-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending Verification</span>
                    @endif
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $dealers->links() }}</div>
@endsection
