@extends('layouts.app')

@section('title', $listing->title)

@section('content')
    <div class="mb-6">
        <a href="{{ route('listings.index') }}" class="text-sm font-medium text-slate-500 hover:text-blue-700">&larr; Browse cars</a>
    </div>

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1.65fr)_minmax(300px,.85fr)]">
        <div class="min-w-0">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                    @if ($listing->images->isNotEmpty())
                        <img src="{{ asset('storage/'.$listing->images->first()->path) }}" class="h-full w-full object-cover" alt="{{ $listing->title }}">
                    @else
                        <div class="flex h-full items-center justify-center bg-gradient-to-br from-slate-100 via-slate-200 to-slate-300 text-slate-500">
                            <div class="text-center">
                                <svg class="mx-auto h-14 w-14 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 14v-3l2-5h12l2 5v3"/><path d="M3 14h18v5H3z"/><path d="M7 19v2m10-2v2"/><circle cx="7" cy="16.5" r=".5" fill="currentColor"/><circle cx="17" cy="16.5" r=".5" fill="currentColor"/></svg>
                                <p class="mt-2 text-sm font-medium">Photos coming soon</p>
                            </div>
                        </div>
                    @endif
                    @if ($listing->is_verified)
                        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 1.5 3 4v5.2c0 4.1 2.9 7.8 7 9.3 4.1-1.5 7-5.2 7-9.3V4l-7-2.5Zm3.3 6.8a.8.8 0 0 0-1.2-1.1L9.2 10.4 8 9.2a.8.8 0 1 0-1.1 1.1l1.8 1.8a.8.8 0 0 0 1.1 0l3.5-3.8Z" clip-rule="evenodd"/></svg>
                            Verified listing
                        </span>
                    @endif
                </div>
                @if ($listing->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2 p-3 sm:gap-3 sm:p-4">
                        @foreach ($listing->images->slice(1, 4) as $image)
                            <div class="aspect-[4/3] overflow-hidden rounded-lg bg-slate-100">
                                <img src="{{ asset('storage/'.$image->path) }}" class="h-full w-full object-cover" alt="{{ $listing->title }} photo {{ $loop->iteration + 1 }}" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <span>{{ ucfirst($listing->condition) }}</span>
                            @if ($listing->is_featured)<span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-800">Featured</span>@endif
                        </div>
                        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $listing->title }}</h1>
                        <p class="mt-2 text-sm text-slate-500">{{ $listing->location ?: 'Location not provided' }}</p>
                    </div>
                    <p class="text-2xl font-bold tracking-tight text-slate-950">{{ $listing->currency }} {{ number_format($listing->price, 0) }}</p>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3 border-y border-slate-100 py-5 sm:grid-cols-4">
                    <div><p class="text-xs text-slate-500">Year</p><p class="mt-1 font-semibold text-slate-900">{{ $listing->year }}</p></div>
                    <div><p class="text-xs text-slate-500">Mileage</p><p class="mt-1 font-semibold text-slate-900">{{ number_format($listing->mileage ?? 0) }} mi</p></div>
                    <div><p class="text-xs text-slate-500">Transmission</p><p class="mt-1 font-semibold text-slate-900">{{ ucfirst($listing->transmission ?? '-') }}</p></div>
                    <div><p class="text-xs text-slate-500">Fuel</p><p class="mt-1 font-semibold text-slate-900">{{ ucfirst($listing->fuel_type ?? '-') }}</p></div>
                </div>

                <h2 class="mt-6 text-lg font-semibold text-slate-950">About this car</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $listing->description ?? 'No description provided.' }}</p>

                <h2 class="mt-8 text-lg font-semibold text-slate-950">Vehicle details</h2>
                <dl class="mt-4 grid grid-cols-1 gap-x-8 gap-y-4 border-t border-slate-100 pt-4 text-sm sm:grid-cols-2">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Make</dt><dd class="font-medium text-slate-900">{{ $listing->make }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Model</dt><dd class="font-medium text-slate-900">{{ $listing->model }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Body type</dt><dd class="font-medium text-slate-900">{{ ucfirst($listing->body_type ?? '-') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Color</dt><dd class="font-medium text-slate-900">{{ ucfirst($listing->color ?? '-') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">VIN</dt><dd class="font-medium text-slate-900">{{ $listing->vin ?? 'Not provided' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Status</dt><dd class="font-medium text-slate-900">{{ ucfirst($listing->status) }}</dd></div>
                </dl>
            </section>

            <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <h2 class="text-lg font-semibold text-slate-950">Ownership history</h2>
                @if ($listing->ownershipRecords->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">No ownership history recorded yet.</p>
                @else
                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach ($listing->ownershipRecords as $record)
                            <li class="flex flex-col justify-between gap-1 py-3 text-sm sm:flex-row">
                                <span class="font-medium text-slate-800">{{ ucfirst($record->event_type) }} &mdash; {{ $record->owner_name }}</span>
                                <span class="text-slate-500">{{ $record->owned_from->format('M Y') }}{{ $record->owned_to ? ' - '.$record->owned_to->format('M Y') : ' - present' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
                <a href="{{ route('ownership.index', $listing) }}" class="mt-4 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-900">View full ownership history <span class="ml-1" aria-hidden="true">&rarr;</span></a>
            </section>

            @if ($similar->isNotEmpty())
                <section class="mt-10">
                    <div class="mb-5 flex items-end justify-between gap-4">
                        <div><p class="text-sm font-semibold uppercase tracking-[.14em] text-blue-700">Keep exploring</p><h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Similar cars</h2></div>
                        <a href="{{ route('listings.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">View all</a>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ($similar as $s)
                            @include('listings.partials.card', ['listing' => $s])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-xs font-semibold uppercase tracking-[.14em] text-slate-500">Listed by</p>
                <h2 class="mt-2 text-lg font-semibold text-slate-950">{{ $listing->dealer->business_name ?? $listing->seller->name }}</h2>
                @if ($listing->dealer && $listing->dealer->is_verified)
                    <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 1.5 3 4v5.2c0 4.1 2.9 7.8 7 9.3 4.1-1.5 7-5.2 7-9.3V4l-7-2.5Zm3.3 6.8a.8.8 0 0 0-1.2-1.1L9.2 10.4 8 9.2a.8.8 0 1 0-1.1 1.1l1.8 1.8a.8.8 0 0 0 1.1 0l3.5-3.8Z" clip-rule="evenodd"/></svg>
                        Verified dealer
                    </p>
                @endif
                @auth
                    <form method="POST" action="{{ route('inquiries.store', $listing) }}" class="mt-5 border-t border-slate-100 pt-5">
                        @csrf
                        <label for="seller-message" class="mb-2 block text-sm font-medium text-slate-700">Message the seller</label>
                        <textarea id="seller-message" name="message" rows="4" class="w-full rounded-xl border-slate-200 text-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" placeholder="Ask a question about this car..."></textarea>
                        <button class="mt-3 w-full rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">Send inquiry</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-5 block rounded-xl bg-blue-700 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-blue-800">Log in to contact seller</a>
                @endauth
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="font-semibold text-slate-950">Make it yours</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Explore financing and insurance options for this car.</p>
                @auth
                    <a href="{{ route('financing.create', $listing) }}" class="mt-4 block rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-800 transition hover:border-blue-300 hover:bg-blue-50">Apply for financing</a>
                    <a href="{{ route('insurance.create', $listing) }}" class="mt-3 block rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-800 transition hover:border-blue-300 hover:bg-blue-50">Get an insurance quote</a>
                @else
                    <a href="{{ route('login') }}" class="mt-4 block rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-800 transition hover:border-blue-300 hover:bg-blue-50">Log in to explore options</a>
                @endauth
            </div>
        </aside>
    </div>
@endsection
