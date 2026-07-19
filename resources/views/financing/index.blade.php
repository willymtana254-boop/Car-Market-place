@extends('layouts.app')

@section('title', 'My Financing Applications')

@section('content')
    <h1 class="text-2xl font-bold mb-6">My Financing Applications</h1>

    <ul class="divide-y bg-white border rounded">
        @forelse ($applications as $app)
            <li class="p-4 flex justify-between items-center">
                <div>
                    <p class="font-medium">{{ $app->listing->title }}</p>
                    <p class="text-sm text-gray-500 capitalize">{{ str_replace('_',' ',$app->status) }}</p>
                </div>
                <a href="{{ route('financing.show', $app) }}" class="text-blue-700 text-sm">View &rarr;</a>
            </li>
        @empty
            <li class="p-4 text-gray-500">No financing applications yet.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $applications->links() }}</div>
@endsection
