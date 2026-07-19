@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="text-center py-12">
        <h1 class="text-4xl font-bold mb-4">Find, Compare and Buy Your Next Car</h1>
        <p class="text-gray-600 mb-6">Browse verified dealers, compare prices, apply for financing and insurance -- all in one place.</p>
        <form action="{{ route('listings.index') }}" class="flex justify-center gap-2">
            <input type="text" name="q" placeholder="Search make, model..." class="border rounded px-4 py-2 w-80">
            <button class="bg-blue-700 text-white px-6 py-2 rounded">Search</button>
        </form>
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
