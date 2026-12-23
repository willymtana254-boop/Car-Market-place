@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="text-center py-12">
        <h1 class="text-4xl font-bold mb-4">Africa's Way to Buy, Sell &amp; Own a Car</h1>
        <p class="text-gray-600 mb-6">{{ number_format($verifiedCount) }} verified, inspected cars ready to drive -- plus financing, insurance, imports and vehicle history in one place.</p>
        <form action="{{ route('listings.index') }}" class="flex justify-center gap-2 flex-wrap">
            <input type="text" name="q" placeholder="Search make, model..." class="border rounded px-4 py-2 w-80">
            <button class="bg-blue-700 text-white px-6 py-2 rounded">Search</button>
        </form>
        <div class="flex justify-center gap-3 mt-4 flex-wrap text-sm">
            <a href="{{ route('listings.index', ['verified_only' => 1]) }}" class="bg-green-700 text-white px-4 py-2 rounded">&check; View Verified Cars</a>
            <a href="{{ route('valuation.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded">Value Your Car</a>
            <a href="{{ route('imports.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded">Import A Car</a>
        </div>
    </section>

    <section>
        <h2 class="text-2xl font-semibold mb-4">Featured Listings</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($featured as $listing)
                @include('listings.partials.card', ['listing' => $listing])
            @endforeach
        </div>
    </section>
@endsection
