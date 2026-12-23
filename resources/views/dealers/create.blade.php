@extends('layouts.app')

@section('title', 'Become a Dealer')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Apply as a Verified Dealer</h1>

    <form method="POST" action="{{ route('dealers.store') }}" enctype="multipart/form-data" class="grid gap-4 bg-white border rounded p-6 max-w-xl">
        @csrf
        <input name="business_name" placeholder="Business name" class="border rounded px-3 py-2" required>
        <input name="license_number" placeholder="Business license number" class="border rounded px-3 py-2">
        <input name="location" placeholder="Location" class="border rounded px-3 py-2">
        <textarea name="description" rows="4" placeholder="Tell buyers about your dealership" class="border rounded px-3 py-2"></textarea>
        <label class="text-sm">Logo
            <input type="file" name="logo" accept="image/*" class="border rounded px-3 py-2 w-full">
        </label>
        <label class="text-sm">Cover photo (shown on your dealer page)
            <input type="file" name="cover_photo" accept="image/*" class="border rounded px-3 py-2 w-full">
        </label>
        <button class="bg-blue-700 text-white rounded py-2">Submit Application</button>
        <p class="text-xs text-gray-500">Your dealership will be marked "Pending Verification" until reviewed by our team.</p>
    </form>
@endsection
