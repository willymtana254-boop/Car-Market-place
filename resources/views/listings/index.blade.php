@extends('layouts.app')

@section('title', 'Browse cars')

@section('content')
    <section class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-[.14em] text-blue-700">Find your next car</p>
        <div class="mt-2 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-950">Browse cars</h1>
                <p class="mt-2 text-slate-600">Compare listings and find the right fit for your next journey.</p>
            </div>
            <a href="{{ route('listings.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">Sell your car</a>
        </div>
    </section>

    <form class="mb-8 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(220px,1.5fr)_1fr_1fr_1fr_auto]">
            <label class="sr-only" for="listing-search">Search make or model</label>
            <input id="listing-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search make or model" class="rounded-xl border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
            <label class="sr-only" for="min-price">Minimum price</label>
            <input id="min-price" type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min price" class="rounded-xl border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
            <label class="sr-only" for="max-price">Maximum price</label>
            <input id="max-price" type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max price" class="rounded-xl border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
            <label class="sr-only" for="condition">Condition</label>
            <select id="condition" name="condition" class="rounded-xl border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                <option value="">Any condition</option>
                <option value="new" @selected(request('condition') === 'new')>New</option>
                <option value="used" @selected(request('condition') === 'used')>Used</option>
            </select>
            <button class="rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">Search</button>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="verified_only" value="1" @checked(request()->boolean('verified_only')) class="rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                Show verified cars only
            </label>
            @if (request()->query())
                <a href="{{ route('listings.index') }}" class="text-sm font-medium text-slate-500 hover:text-blue-700">Clear filters</a>
            @endif
        </div>
    </form>

    <div class="mb-4 flex items-center justify-between text-sm text-slate-500">
        <p>{{ $listings->total() }} {{ \Illuminate\Support\Str::plural('car', $listings->total()) }} available</p>
        <a href="{{ route('listings.index', ['verified_only' => 1]) }}" class="font-semibold text-blue-700 hover:text-blue-900">Browse verified cars <span aria-hidden="true">&rarr;</span></a>
    </div>

    @if ($listings->isNotEmpty())
        <form id="compare-form" action="{{ route('listings.compare') }}" method="GET">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($listings as $listing)
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        @include('listings.partials.card', ['listing' => $listing])
                        <label class="flex cursor-pointer items-center gap-2 border-t border-slate-100 px-4 py-3 text-xs font-medium text-slate-500">
                            <input type="checkbox" name="ids[]" value="{{ $listing->id }}" class="rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                            Add to compare
                        </label>
                    </div>
                @endforeach
            </div>
            <button class="mt-6 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Compare selected</button>
        </form>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <h2 class="text-lg font-semibold text-slate-900">No cars match those filters</h2>
            <p class="mt-2 text-sm text-slate-600">Try a different search or clear your filters to see all available cars.</p>
            <a href="{{ route('listings.index') }}" class="mt-5 inline-flex rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">See all cars</a>
        </div>
    @endif

    <div class="mt-8">{{ $listings->links() }}</div>
@endsection
