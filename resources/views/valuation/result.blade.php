@extends('layouts.app')

@section('title', 'Valuation Result')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Estimated Value</h1>

    <div class="bg-white border rounded p-6 max-w-xl">
        <p class="text-gray-500 mb-2">{{ $year }} {{ $make }} {{ $model }} &middot; {{ number_format($mileage) }} mi &middot; {{ ucfirst($condition) }} condition</p>
        <p class="text-3xl font-bold text-blue-700 mb-2">{{ number_format($estimate, 0) }}</p>
        <p class="text-sm text-gray-500">Estimated range: {{ number_format($low, 0) }} - {{ number_format($high, 0) }}</p>
        <p class="text-xs text-gray-400 mt-4">This is an automated estimate based on age, mileage and condition. Actual sale price depends on market demand and inspection.</p>
        <a href="{{ route('listings.create') }}" class="inline-block mt-4 bg-blue-700 text-white rounded px-4 py-2 text-sm">List This Car For Sale</a>
    </div>
@endsection
