@extends('layouts.app')

@section('title', 'Verified Dealers')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Dealers</h1>
        <a href="{{ route('dealers.create') }}" class="text-blue-700 text-sm">Register as a dealer &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($dealers as $dealer)
            <a href="{{ route('dealers.show', $dealer) }}" class="block border rounded-lg bg-white p-4 hover:shadow-lg transition">
                <h3 class="font-semibold">{{ $dealer->business_name }}</h3>
                <p class="text-sm text-gray-500">{{ $dealer->location }}</p>
                <p class="text-sm mt-2">{{ $dealer->car_listings_count }} listings</p>
                @if ($dealer->is_verified)
                    <span class="inline-block mt-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded">&check; Verified</span>
                @else
                    <span class="inline-block mt-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending Verification</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $dealers->links() }}</div>
@endsection
