<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8fafc">
    <meta name="description" content="Discover cars, compare listings, and buy with confidence on Car Marketplace.">
    <title>@hasSection('title') @yield('title') | @endif{{ config('app.name', 'Car Marketplace') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <nav class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-2.5" aria-label="Car Marketplace home">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-700 text-white shadow-sm transition group-hover:bg-blue-800">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 14v-3l2-5h12l2 5v3"/><path d="M3 14h18v5H3z"/><path d="M7 19v2m10-2v2"/><circle cx="7" cy="16.5" r=".5" fill="currentColor"/><circle cx="17" cy="16.5" r=".5" fill="currentColor"/></svg>
                </span>
                <span class="text-base font-bold tracking-tight text-slate-950 sm:text-lg">Car Marketplace</span>
            </a>
            <div class="flex items-center gap-3 text-sm font-medium sm:gap-5">
                <a href="{{ route('listings.index') }}" class="hidden text-slate-600 transition hover:text-blue-700 sm:inline">Browse cars</a>
                <a href="{{ route('listings.index', ['verified_only' => 1]) }}" class="hidden text-slate-600 transition hover:text-blue-700 md:inline">Verified</a>
                <a href="{{ route('dealers.index') }}" class="hidden text-slate-600 transition hover:text-blue-700 lg:inline">Dealers</a>
                <a href="{{ route('valuation.create') }}" class="hidden text-slate-600 transition hover:text-blue-700 md:inline">Value my car</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden text-slate-600 transition hover:text-blue-700 lg:inline">Dashboard</a>
                    <a href="{{ route('listings.create') }}" class="rounded-xl bg-blue-700 px-4 py-2.5 font-semibold text-white transition hover:bg-blue-800">Sell a car</a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button class="text-slate-500 transition hover:text-slate-900">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 transition hover:text-blue-700">Log in</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-blue-700 px-4 py-2.5 font-semibold text-white transition hover:bg-blue-800">Sell a car</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="mb-6 space-y-3">
            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="font-semibold text-slate-800">Car Marketplace</a>
            <div class="flex flex-wrap gap-x-5 gap-y-2">
                <a href="{{ route('listings.index') }}" class="hover:text-blue-700">Browse cars</a>
                <a href="{{ route('dealers.index') }}" class="hover:text-blue-700">Dealers</a>
                <a href="{{ route('mechanics.index') }}" class="hover:text-blue-700">Mechanics</a>
                <a href="{{ route('valuation.create') }}" class="hover:text-blue-700">Value your car</a>
            </div>
            <p>&copy; {{ date('Y') }} Car Marketplace. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
