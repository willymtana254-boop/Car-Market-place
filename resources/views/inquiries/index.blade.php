@extends('layouts.app')

@section('title', 'My Inquiries')

@section('content')
    <h1 class="text-2xl font-bold mb-6">My Inquiries</h1>

    <ul class="divide-y bg-white border rounded">
        @forelse ($inquiries as $inquiry)
            <li class="p-4">
                <p class="font-medium">{{ $inquiry->listing->title }}</p>
                <p class="text-sm text-gray-600">{{ $inquiry->message }}</p>
                <p class="text-xs text-gray-400 capitalize mt-1">{{ $inquiry->status }}</p>
            </li>
        @empty
            <li class="p-4 text-gray-500">No inquiries yet.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $inquiries->links() }}</div>
@endsection
