@extends('layouts.app')

@section('title', 'Import Request')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Import Request</h1>

    <div class="bg-white border rounded p-6 max-w-xl">
        <p><strong>Vehicle:</strong> {{ $importRequest->year }} {{ $importRequest->make }} {{ $importRequest->model }}</p>
        <p><strong>Origin:</strong> {{ $importRequest->origin_country ?? 'Not specified' }}</p>
        <p><strong>Budget:</strong> {{ $importRequest->budget ? number_format($importRequest->budget, 2) : 'Not specified' }}</p>
        <p><strong>Needs financing:</strong> {{ $importRequest->needs_financing ? 'Yes' : 'No' }}</p>
        <p><strong>Status:</strong> <span class="capitalize">{{ str_replace('_',' ',$importRequest->status) }}</span></p>
        @if ($importRequest->notes)
            <p class="mt-3 text-gray-600">{{ $importRequest->notes }}</p>
        @endif
    </div>
@endsection
