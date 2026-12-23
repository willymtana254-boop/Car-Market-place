@extends('layouts.app')

@section('title', 'Financing Application')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Financing Application</h1>

    <div class="bg-white border rounded p-6 max-w-xl">
        <p><strong>Vehicle:</strong> {{ $application->listing->title }}</p>
        <p><strong>Financing type:</strong> {{ ucfirst($application->financing_type) }}</p>
        <p><strong>Requested amount:</strong> {{ number_format($application->requested_amount, 2) }}</p>
        <p><strong>Down payment:</strong> {{ number_format($application->down_payment, 2) }}</p>
        <p><strong>Loan term:</strong> {{ $application->loan_term_months }} months</p>
        <p><strong>Estimated monthly payment:</strong> {{ number_format($application->estimatedMonthlyPayment(), 2) }}</p>
        <p><strong>Status:</strong> <span class="capitalize">{{ str_replace('_', ' ', $application->status) }}</span></p>
        <p class="text-xs text-gray-500 mt-4">This is an indicative estimate. A financing partner will confirm final terms after review.</p>
    </div>
@endsection
