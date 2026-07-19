@extends('layouts.app')

@section('title', 'Browse Listings')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Browse Listings</h1>

    <form class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-8 bg-white p-4 rounded border">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="border rounded px-3 py-2 col-span-2">
        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min price" class="border rounded px-3 py-2">
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max price" class="border rounded px-3 py-2">
        <select name="condition" class="border rounded px-3 py-2">
            <option value="">Any condition</option>
            <option value="new" @selected(request('condition')==='new')>New</option>
            <option value="used" @selected(request('condition')==='used')>Used</option>
        </select>
        <button class="bg-blue-700 text-white rounded px-3 py-2 col-span-2 md:col-span-1">Filter</button>
    </form>

    <form id="compare-form" action="{{ route('listings.compare') }}" method="GET">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            @foreach ($listings as $listing)
                <div class="border rounded-lg bg-white overflow-hidden">
                    @include('listings.partials.card', ['listing' => $listing])
                    <label class="flex items-center gap-2 px-4 pb-3 text-sm text-gray-600">
                        <input type="checkbox" name="ids[]" value="{{ $listing->id }}"> Add to compare
                    </label>
                </div>
            @endforeach
        </div>
        <button class="bg-gray-800 text-white px-4 py-2 rounded">Compare Selected</button>
    </form>

    <div class="mt-8">{{ $listings->links() }}</div>
@endsection
