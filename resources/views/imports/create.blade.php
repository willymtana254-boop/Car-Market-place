@extends('layouts.app')

@section('title', 'Import A Car')

@section('content')
    <h1 class="text-2xl font-bold mb-2">Import A Car</h1>
    <p class="text-gray-500 mb-6">Tell us what you want and we'll source, ship and clear it for you.</p>

    <form method="POST" action="{{ route('imports.store') }}" class="grid gap-4 bg-white border rounded p-6 max-w-xl">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <input name="make" placeholder="Make" class="border rounded px-3 py-2" required>
            <input name="model" placeholder="Model" class="border rounded px-3 py-2" required>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <input name="year" type="number" placeholder="Year" class="border rounded px-3 py-2" required>
            <input name="origin_country" placeholder="Origin country (e.g. Japan, UK)" class="border rounded px-3 py-2">
        </div>
        <input name="budget" type="number" step="0.01" placeholder="Budget" class="border rounded px-3 py-2">
        <label class="text-sm flex items-center gap-2">
            <input type="checkbox" name="needs_financing" value="1"> I'll need import financing
        </label>
        <textarea name="notes" rows="3" placeholder="Any specific trim, color, or requirements" class="border rounded px-3 py-2"></textarea>
        <button class="bg-blue-700 text-white rounded py-2">Submit Import Request</button>
    </form>
@endsection
