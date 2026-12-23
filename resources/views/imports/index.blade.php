@extends('layouts.app')

@section('title', 'My Import Requests')

@section('content')
    <h1 class="text-2xl font-bold mb-6">My Import Requests</h1>

    <ul class="divide-y bg-white border rounded">
        @forelse ($requests as $r)
            <li class="p-4 flex justify-between items-center">
                <div>
                    <p class="font-medium">{{ $r->year }} {{ $r->make }} {{ $r->model }}</p>
                    <p class="text-sm text-gray-500 capitalize">{{ str_replace('_',' ',$r->status) }}</p>
                </div>
                <a href="{{ route('imports.show', $r) }}" class="text-blue-700 text-sm">View &rarr;</a>
            </li>
        @empty
            <li class="p-4 text-gray-500">No import requests yet.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $requests->links() }}</div>
@endsection
