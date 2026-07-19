@extends('layouts.app')

@section('title', 'Insurance Policy')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Insurance Quote</h1>

    <div class="bg-white border rounded p-6 max-w-xl">
        <p><strong>Vehicle:</strong> {{ $policy->listing->title }}</p>
        <p><strong>Coverage type:</strong> {{ ucfirst(str_replace('_',' ',$policy->coverage_type)) }}</p>
        <p><strong>Estimated annual premium:</strong> {{ number_format($policy->premium_amount, 2) }}</p>
        <p><strong>Status:</strong> <span class="capitalize">{{ $policy->status }}</span></p>
        <p class="text-xs text-gray-500 mt-4">This is an estimated premium. Final pricing is confirmed by the insurance provider.</p>
    </div>
@endsection
