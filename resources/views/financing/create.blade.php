@extends('layouts.app')

@section('title', 'Apply for Financing')

@section('content')
    <h1 class="text-2xl font-bold mb-2">Apply for Financing</h1>
    <p class="text-gray-500 mb-6">{{ $listing->title }} &middot; {{ $listing->currency }} {{ number_format($listing->price, 0) }}</p>

    <form method="POST" action="{{ route('financing.store', $listing) }}" class="grid gap-4 bg-white border rounded p-6 max-w-xl">
        @csrf
        <label class="text-sm">Financing type
            <select name="financing_type" class="border rounded px-3 py-2 w-full" required>
                <option value="purchase">Purchase Financing (buy this car)</option>
                <option value="logbook">Logbook Financing (borrow against a car you own)</option>
                <option value="import">Import Financing</option>
            </select>
        </label>
        <label class="text-sm">Requested loan amount
            <input name="requested_amount" type="number" step="0.01" value="{{ $listing->price }}" class="border rounded px-3 py-2 w-full" required>
        </label>
        <label class="text-sm">Down payment
            <input name="down_payment" type="number" step="0.01" value="0" class="border rounded px-3 py-2 w-full" required>
        </label>
        <label class="text-sm">Loan term (months)
            <input name="loan_term_months" type="number" value="48" min="6" max="96" class="border rounded px-3 py-2 w-full" required>
        </label>
        <label class="text-sm">Monthly income
            <input name="monthly_income" type="number" step="0.01" class="border rounded px-3 py-2 w-full">
        </label>
        <label class="text-sm">Employment status
            <input name="employment_status" class="border rounded px-3 py-2 w-full" placeholder="e.g. Employed, Self-employed">
        </label>
        <button class="bg-blue-700 text-white rounded py-2">Submit Application</button>
    </form>
@endsection
