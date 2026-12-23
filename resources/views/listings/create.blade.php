@extends('layouts.app')

@section('title', 'List Your Car')

@section('content')
    <h1 class="text-2xl font-bold mb-6">List Your Car</h1>

    <form method="POST" action="{{ route('listings.store') }}" enctype="multipart/form-data" class="grid grid-cols-2 gap-4 bg-white border rounded p-6 max-w-3xl">
        @csrf
        <input name="title" placeholder="Title (e.g. 2020 Toyota Corolla)" class="border rounded px-3 py-2 col-span-2" required>
        <input name="make" placeholder="Make" class="border rounded px-3 py-2" required>
        <input name="model" placeholder="Model" class="border rounded px-3 py-2" required>
        <input name="year" type="number" placeholder="Year" class="border rounded px-3 py-2" required>
        <select name="condition" class="border rounded px-3 py-2" required>
            <option value="used">Used</option>
            <option value="new">New</option>
        </select>
        <input name="price" type="number" step="0.01" placeholder="Price" class="border rounded px-3 py-2" required>
        <input name="vin" placeholder="VIN (optional)" class="border rounded px-3 py-2">
        <input name="mileage" type="number" placeholder="Mileage" class="border rounded px-3 py-2">
        <input name="transmission" placeholder="Transmission" class="border rounded px-3 py-2">
        <input name="fuel_type" placeholder="Fuel type" class="border rounded px-3 py-2">
        <input name="body_type" placeholder="Body type" class="border rounded px-3 py-2">
        <input name="color" placeholder="Color" class="border rounded px-3 py-2">
        <input name="location" placeholder="Location" class="border rounded px-3 py-2 col-span-2">
        <textarea name="description" placeholder="Description" rows="4" class="border rounded px-3 py-2 col-span-2"></textarea>
        <label class="text-sm col-span-2">Photos (up to 10 -- the first one becomes the main photo)
            <input type="file" name="photos[]" accept="image/*" multiple class="border rounded px-3 py-2 w-full">
        </label>
        <button class="bg-blue-700 text-white rounded py-2 col-span-2">Publish Listing</button>
    </form>
@endsection
