@extends('layouts.app')

@section('title', 'My Insurance Policies')

@section('content')
    <h1 class="text-2xl font-bold mb-6">My Insurance Policies</h1>

    <ul class="divide-y bg-white border rounded">
        @forelse ($policies as $policy)
            <li class="p-4 flex justify-between items-center">
                <div>
                    <p class="font-medium">{{ $policy->listing->title }}</p>
                    <p class="text-sm text-gray-500 capitalize">{{ $policy->status }} &middot; {{ ucfirst(str_replace('_',' ',$policy->coverage_type)) }}</p>
                </div>
                <a href="{{ route('insurance.show', $policy) }}" class="text-blue-700 text-sm">View &rarr;</a>
            </li>
        @empty
            <li class="p-4 text-gray-500">No insurance policies yet.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $policies->links() }}</div>
@endsection
