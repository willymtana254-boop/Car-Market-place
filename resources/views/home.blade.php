@extends('layouts.app')

@section('title', 'Find your next car')

@section('content')
    <section class="market-hero relative isolate overflow-hidden rounded-[2rem] bg-slate-950 text-white">
        <div class="market-hero__photo absolute inset-0 -z-20" aria-hidden="true"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-slate-950 via-slate-950/85 to-slate-950/20"></div>

        <div class="relative grid min-h-[560px] items-center gap-10 px-6 py-14 sm:px-10 lg:grid-cols-[1.1fr_.9fr] lg:px-16 lg:py-20">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[.16em] text-white/90 backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Built for Africa's roads
                </span>
                <h1 class="mt-6 text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Find a car that<br class="hidden sm:block"> moves you.
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-slate-200 sm:text-lg">
                    Shop with confidence. Discover verified cars, compare your options, and explore financing and insurance as you get ready for the road.
                </p>

                <form action="{{ route('listings.index') }}" class="mt-8 flex max-w-2xl flex-col gap-3 rounded-2xl bg-white p-2 shadow-2xl shadow-black/20 sm:flex-row">
                    <label class="sr-only" for="home-search">Search make, model, or keyword</label>
                    <div class="flex flex-1 items-center gap-3 px-3">
                        <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path>
                        </svg>
                        <input id="home-search" type="search" name="q" placeholder="Try “Toyota Corolla”" class="w-full border-0 bg-transparent py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-0">
                    </div>
                    <button class="rounded-xl bg-blue-700 px-7 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Search cars
                    </button>
                </form>

                <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-slate-200">
                    <a href="{{ route('listings.index', ['verified_only' => 1]) }}" class="inline-flex items-center gap-2 transition hover:text-white">
                        <svg class="h-4 w-4 text-emerald-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 1.5 3 4v5.2c0 4.1 2.9 7.8 7 9.3 4.1-1.5 7-5.2 7-9.3V4l-7-2.5Zm3.3 6.8a.8.8 0 0 0-1.2-1.1L9.2 10.4 8 9.2a.8.8 0 1 0-1.1 1.1l1.8 1.8a.8.8 0 0 0 1.1 0l3.5-3.8Z" clip-rule="evenodd"/></svg>
                        Browse verified cars
                    </a>
                    <a href="{{ route('valuation.create') }}" class="transition hover:text-white">Value your car <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ route('imports.create') }}" class="transition hover:text-white">Import a car <span aria-hidden="true">&rarr;</span></a>
                </div>
            </div>

            <div class="hidden lg:block">
                <div class="ml-auto max-w-xs rounded-2xl border border-white/20 bg-slate-950/45 p-5 shadow-xl backdrop-blur-md">
                    <p class="text-xs font-semibold uppercase tracking-[.16em] text-slate-300">Shop with confidence</p>
                    <p class="mt-3 text-4xl font-bold">{{ number_format($verifiedCount) }}</p>
                    <p class="mt-1 text-sm text-slate-200">verified cars currently available</p>
                    <a href="{{ route('listings.index', ['verified_only' => 1]) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-blue-200">
                        Explore verified listings <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-16 sm:mt-20">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[.14em] text-blue-700">Handpicked for you</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Featured cars</h2>
                <p class="mt-2 text-slate-600">Explore standout listings from sellers across the marketplace.</p>
            </div>
            <a href="{{ route('listings.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900">
                Browse all cars <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @if ($featured->isNotEmpty())
            <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featured as $listing)
                    @include('listings.partials.card', ['listing' => $listing])
                @endforeach
            </div>
        @else
            <div class="mt-7 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h3 class="text-lg font-semibold text-slate-900">New listings are on the way</h3>
                <p class="mt-2 text-sm text-slate-600">Check back soon or browse all available cars.</p>
                <a href="{{ route('listings.index') }}" class="mt-5 inline-flex rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Browse cars</a>
            </div>
        @endif
    </section>

    <section class="mt-16 grid gap-5 sm:mt-20 md:grid-cols-3">
        <a href="{{ route('listings.index', ['verified_only' => 1]) }}" class="service-tile group">
            <span class="service-tile__icon bg-emerald-50 text-emerald-700">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4.5 6v5.2c0 4.7 3.2 8.7 7.5 9.8 4.3-1.1 7.5-5.1 7.5-9.8V6L12 3Z"/><path d="m8.8 12 2.1 2.1 4.5-4.6"/></svg>
            </span>
            <span class="mt-5 block text-lg font-semibold text-slate-950">Buy with confidence</span>
            <span class="mt-2 block text-sm leading-6 text-slate-600">Find verified cars and make a more informed choice.</span>
            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-700">Explore verified cars <span class="transition group-hover:translate-x-1" aria-hidden="true">&rarr;</span></span>
        </a>
        <a href="{{ route('valuation.create') }}" class="service-tile group">
            <span class="service-tile__icon bg-blue-50 text-blue-700">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 19V5m0 14h16"/><path d="m7 15 4-4 3 2 5-6"/><path d="M16 7h3v3"/></svg>
            </span>
            <span class="mt-5 block text-lg font-semibold text-slate-950">Know what your car is worth</span>
            <span class="mt-2 block text-sm leading-6 text-slate-600">Get a quick estimate before you decide to sell.</span>
            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-700">Value your car <span class="transition group-hover:translate-x-1" aria-hidden="true">&rarr;</span></span>
        </a>
        <a href="{{ route('listings.create') }}" class="service-tile group">
            <span class="service-tile__icon bg-amber-50 text-amber-700">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 14v-3l2-5h12l2 5v3"/><path d="M3 14h18v5H3z"/><path d="M7 19v2m10-2v2M7 14v-2m10 2v-2"/><circle cx="7" cy="16.5" r=".5" fill="currentColor"/><circle cx="17" cy="16.5" r=".5" fill="currentColor"/></svg>
            </span>
            <span class="mt-5 block text-lg font-semibold text-slate-950">Ready for your next chapter?</span>
            <span class="mt-2 block text-sm leading-6 text-slate-600">Create a listing and connect with interested buyers.</span>
            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-700">Sell your car <span class="transition group-hover:translate-x-1" aria-hidden="true">&rarr;</span></span>
        </a>
    </section>
@endsection
