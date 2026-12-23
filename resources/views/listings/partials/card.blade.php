<a href="{{ route('listings.show', $listing) }}" class="group block overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-xl hover:shadow-slate-900/10">
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
        @if ($listing->primaryImage)
            <img src="{{ asset('storage/'.$listing->primaryImage->path) }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" alt="{{ $listing->title }}" loading="lazy">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-100 via-slate-200 to-slate-300">
                <div class="text-center text-slate-500">
                    <svg class="mx-auto h-12 w-12 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 14v-3l2-5h12l2 5v3"/><path d="M3 14h18v5H3z"/><path d="M7 19v2m10-2v2"/><circle cx="7" cy="16.5" r=".5" fill="currentColor"/><circle cx="17" cy="16.5" r=".5" fill="currentColor"/></svg>
                    <span class="mt-2 block text-xs font-medium">Photos coming soon</span>
                </div>
            </div>
        @endif
        <div class="absolute left-3 top-3 flex flex-wrap gap-2">
            @if ($listing->is_verified)
                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white shadow-sm">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 1.5 3 4v5.2c0 4.1 2.9 7.8 7 9.3 4.1-1.5 7-5.2 7-9.3V4l-7-2.5Zm3.3 6.8a.8.8 0 0 0-1.2-1.1L9.2 10.4 8 9.2a.8.8 0 1 0-1.1 1.1l1.8 1.8a.8.8 0 0 0 1.1 0l3.5-3.8Z" clip-rule="evenodd"/></svg>
                    Verified
                </span>
            @endif
            @if ($listing->is_featured)
                <span class="rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-slate-800 shadow-sm">Featured</span>
            @endif
        </div>
    </div>
    <div class="p-4 sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <h3 class="line-clamp-2 font-semibold leading-6 text-slate-900 transition group-hover:text-blue-700">{{ $listing->title }}</h3>
            @if ($listing->condition)
                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-slate-600">{{ ucfirst($listing->condition) }}</span>
            @endif
        </div>
        <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
            @if ($listing->year)<span>{{ $listing->year }}</span><span aria-hidden="true">&middot;</span>@endif
            <span>{{ number_format($listing->mileage ?? 0) }} mi</span>
            @if ($listing->transmission)<span aria-hidden="true">&middot;</span><span>{{ ucfirst($listing->transmission) }}</span>@endif
        </div>
        <div class="mt-4 border-t border-slate-100 pt-4">
            <p class="text-lg font-bold tracking-tight text-slate-950">{{ $listing->currency }} {{ number_format($listing->price, 0) }}</p>
            <div class="mt-2 flex items-center justify-between gap-2 text-xs text-slate-500">
                @if ($listing->location)
                    <span class="truncate">{{ $listing->location }}</span>
                @elseif ($listing->dealer)
                    <span class="truncate">{{ $listing->dealer->business_name }}</span>
                @else
                    <span>Private seller</span>
                @endif
                <span class="shrink-0 font-semibold text-blue-700">View car <span aria-hidden="true">&rarr;</span></span>
            </div>
            @if ($listing->dealer && $listing->dealer->is_verified)
                <p class="mt-2 text-[11px] font-medium text-emerald-700">Verified dealer</p>
            @endif
        </div>
    </div>
</a>
