@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Welcome, {{ auth()->user()->name }}</h1>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white border rounded p-4">
            <h2 class="font-semibold mb-3">My Listings</h2>
            <ul class="divide-y">
                @forelse ($myListings as $l)
                    <li class="py-2 text-sm flex justify-between">
                        <a href="{{ route('listings.show', $l) }}" class="text-blue-700">{{ $l->title }}</a>
                        <span class="text-gray-500 capitalize">{{ $l->status }}</span>
                    </li>
                @empty
                    <li class="py-2 text-sm text-gray-500">No listings yet.</li>
                @endforelse
            </ul>
            <a href="{{ route('listings.create') }}" class="text-sm text-blue-700 mt-3 inline-block">+ New listing</a>
        </div>

        <div class="bg-white border rounded p-4">
            <h2 class="font-semibold mb-3">Financing Applications</h2>
            <ul class="divide-y">
                @forelse ($myFinancing as $f)
                    <li class="py-2 text-sm flex justify-between">
                        <span>{{ $f->listing->title }}</span>
                        <span class="text-gray-500 capitalize">{{ str_replace('_',' ',$f->status) }}</span>
                    </li>
                @empty
                    <li class="py-2 text-sm text-gray-500">No applications yet.</li>
                @endforelse
            </ul>
            <a href="{{ route('financing.index') }}" class="text-sm text-blue-700 mt-3 inline-block">View all &rarr;</a>
        </div>

        <div class="bg-white border rounded p-4">
            <h2 class="font-semibold mb-3">Insurance Policies</h2>
            <ul class="divide-y">
                @forelse ($myInsurance as $i)
                    <li class="py-2 text-sm flex justify-between">
                        <span>{{ $i->listing->title }}</span>
                        <span class="text-gray-500 capitalize">{{ $i->status }}</span>
                    </li>
                @empty
                    <li class="py-2 text-sm text-gray-500">No policies yet.</li>
                @endforelse
            </ul>
            <a href="{{ route('insurance.index') }}" class="text-sm text-blue-700 mt-3 inline-block">View all &rarr;</a>
        </div>

        <div class="bg-white border rounded p-4">
            <h2 class="font-semibold mb-3">Inquiries Sent</h2>
            <ul class="divide-y">
                @forelse ($myInquiries as $i)
                    <li class="py-2 text-sm flex justify-between">
                        <span>{{ $i->listing->title }}</span>
                        <span class="text-gray-500 capitalize">{{ $i->status }}</span>
                    </li>
                @empty
                    <li class="py-2 text-sm text-gray-500">No inquiries yet.</li>
                @endforelse
            </ul>
            <a href="{{ route('inquiries.index') }}" class="text-sm text-blue-700 mt-3 inline-block">View all &rarr;</a>
        </div>
    </div>
@endsection
