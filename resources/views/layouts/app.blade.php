<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Car Marketplace') }} @hasSection('title') - @yield('title') @endif</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <nav class="bg-white border-b shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between flex-wrap gap-2">
            <a href="{{ route('home') }}" class="font-bold text-xl text-blue-700">Car Marketplace</a>
            <div class="flex gap-4 text-sm items-center flex-wrap">
                <a href="{{ route('listings.index') }}" class="hover:text-blue-700">Browse</a>
                <a href="{{ route('listings.index', ['verified_only' => 1]) }}" class="hover:text-blue-700">Verified Cars</a>
                <a href="{{ route('dealers.index') }}" class="hover:text-blue-700">Dealers</a>
                <a href="{{ route('mechanics.index') }}" class="hover:text-blue-700">Mechanics</a>
                <a href="{{ route('valuation.create') }}" class="hover:text-blue-700">Value My Car</a>
                @auth
                    <a href="{{ route('imports.create') }}" class="hover:text-blue-700">Import A Car</a>
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-700">Dashboard</a>
                    <a href="{{ route('listings.create') }}" class="hover:text-blue-700">Sell a Car</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hover:text-blue-700">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-blue-700">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-700 text-white px-3 py-1.5 rounded">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded bg-green-100 text-green-800 px-4 py-3 text-sm">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded bg-red-100 text-red-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t mt-16 py-6 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Car Marketplace. All rights reserved.
    </footer>
</body>
</html>
