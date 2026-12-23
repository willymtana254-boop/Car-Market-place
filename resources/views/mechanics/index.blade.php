@extends('layouts.app')

@section('title', 'Verified Mechanics')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Mechanics</h1>
        <a href="{{ route('mechanics.create') }}" class="text-blue-700 text-sm">Register as a mechanic &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($mechanics as $mechanic)
            <a href="{{ route('mechanics.show', $mechanic) }}" class="block border rounded-lg bg-white p-4 hover:shadow-lg transition">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 text-xs overflow-hidden">
                        @if ($mechanic->photo_path)
                            <img src="{{ asset('storage/'.$mechanic->photo_path) }}" class="h-full w-full object-cover" alt="{{ $mechanic->business_name }}">
                        @else
                            Photo
                        @endif
                    </div>
                    <h3 class="font-semibold">{{ $mechanic->business_name ?? 'Independent Mechanic' }}</h3>
                </div>
                <p class="text-sm text-gray-500">{{ $mechanic->specialty }}</p>
                <p class="text-sm text-gray-500">{{ $mechanic->location }}</p>
                @if ($mechanic->is_verified)
                    <span class="inline-block mt-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded">&check; Verified</span>
                @else
                    <span class="inline-block mt-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending Verification</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $mechanics->links() }}</div>
@endsection
