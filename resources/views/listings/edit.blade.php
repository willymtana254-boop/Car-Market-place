@extends('layouts.app')

@section('title', 'Edit Listing')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Edit Listing</h1>

    <form method="POST" action="{{ route('listings.update', $listing) }}" class="grid grid-cols-2 gap-4 bg-white border rounded p-6 max-w-3xl">
        @csrf
        @method('PUT')
        <input name="title" value="{{ $listing->title }}" class="border rounded px-3 py-2 col-span-2" required>
        <input name="price" type="number" step="0.01" value="{{ $listing->price }}" class="border rounded px-3 py-2" required>
        <input name="mileage" type="number" value="{{ $listing->mileage }}" class="border rounded px-3 py-2">
        <select name="status" class="border rounded px-3 py-2" required>
            <option value="available" @selected($listing->status==='available')>Available</option>
            <option value="pending" @selected($listing->status==='pending')>Pending</option>
            <option value="sold" @selected($listing->status==='sold')>Sold</option>
        </select>
        <textarea name="description" rows="4" class="border rounded px-3 py-2 col-span-2">{{ $listing->description }}</textarea>
        <button class="bg-blue-700 text-white rounded py-2 col-span-2">Save Changes</button>
    </form>

    <form method="POST" action="{{ route('listings.destroy', $listing) }}" class="mt-4">
        @csrf
        @method('DELETE')
        <button class="text-red-600 text-sm">Delete this listing</button>
    </form>
@endsection
