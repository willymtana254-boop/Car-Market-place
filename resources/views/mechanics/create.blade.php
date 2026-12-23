@extends('layouts.app')

@section('title', 'Become a Mechanic')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Register as a Verified Mechanic</h1>

    <form method="POST" action="{{ route('mechanics.store') }}" enctype="multipart/form-data" class="grid gap-4 bg-white border rounded p-6 max-w-xl">
        @csrf
        <input name="business_name" placeholder="Business name (optional)" class="border rounded px-3 py-2">
        <input name="specialty" placeholder="Specialty (e.g. Engine diagnostics)" class="border rounded px-3 py-2">
        <input name="location" placeholder="Location" class="border rounded px-3 py-2">
        <input name="years_experience" type="number" placeholder="Years of experience" class="border rounded px-3 py-2">
        <textarea name="bio" rows="4" placeholder="Tell buyers about your expertise" class="border rounded px-3 py-2"></textarea>
        <label class="text-sm">Profile photo
            <input type="file" name="photo" accept="image/*" class="border rounded px-3 py-2 w-full">
        </label>
        <button class="bg-blue-700 text-white rounded py-2">Submit Application</button>
        <p class="text-xs text-gray-500">Your profile will be marked "Pending Verification" until reviewed by our team.</p>
    </form>
@endsection
