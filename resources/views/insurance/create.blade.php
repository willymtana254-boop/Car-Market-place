@extends('layouts.app')

@section('title', 'Get Insurance Quote')

@section('content')
    <h1 class="text-2xl font-bold mb-2">Get an Insurance Quote</h1>
    <p class="text-gray-500 mb-6">{{ $listing->title }} &middot; {{ $listing->currency }} {{ number_format($listing->price, 0) }}</p>

    <form method="POST" action="{{ route('insurance.store', $listing) }}" class="grid gap-4 bg-white border rounded p-6 max-w-xl">
        @csrf
        <label class="text-sm">Preferred provider (optional)
            <input name="provider_name" class="border rounded px-3 py-2 w-full" placeholder="e.g. Jubilee, CIC, AAR">
        </label>
        <label class="text-sm">Coverage type
            <select name="coverage_type" class="border rounded px-3 py-2 w-full" required>
                <option value="third_party">Third Party</option>
                <option value="collision">Collision</option>
                <option value="comprehensive">Comprehensive</option>
            </select>
        </label>
        <label class="text-sm">Preferred start date
            <input name="start_date" type="date" class="border rounded px-3 py-2 w-full">
        </label>
        <button class="bg-green-700 text-white rounded py-2">Get Quote</button>
    </form>
@endsection
