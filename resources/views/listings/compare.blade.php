@extends('layouts.app')

@section('title', 'Compare Listings')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Compare Listings</h1>

    @if ($listings->isEmpty())
        <p class="text-gray-500">Select at least two listings from the browse page to compare.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border rounded">
                <thead>
                    <tr class="text-left border-b">
                        <th class="p-3">Spec</th>
                        @foreach ($listings as $listing)
                            <th class="p-3">{{ $listing->title }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ([
                        'Price' => fn($l) => $l->currency.' '.number_format($l->price, 0),
                        'Condition' => fn($l) => ucfirst($l->condition),
                        'Year' => fn($l) => $l->year,
                        'Mileage' => fn($l) => number_format($l->mileage ?? 0).' mi',
                        'Transmission' => fn($l) => ucfirst($l->transmission ?? '-'),
                        'Fuel Type' => fn($l) => ucfirst($l->fuel_type ?? '-'),
                        'Location' => fn($l) => $l->location ?? '-',
                        'Seller' => fn($l) => $l->dealer->business_name ?? $l->seller->name,
                        'Verified Dealer' => fn($l) => ($l->dealer && $l->dealer->is_verified) ? 'Yes' : 'No',
                    ] as $label => $accessor)
                        <tr class="border-b">
                            <td class="p-3 font-medium text-gray-600">{{ $label }}</td>
                            @foreach ($listings as $listing)
                                <td class="p-3">{{ $accessor($listing) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <td class="p-3"></td>
                        @foreach ($listings as $listing)
                            <td class="p-3"><a href="{{ route('listings.show', $listing) }}" class="text-blue-700">View listing &rarr;</a></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
@endsection
