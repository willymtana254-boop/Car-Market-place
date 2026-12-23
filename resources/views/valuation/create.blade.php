@extends('layouts.app')

@section('title', 'Value My Car')

@section('content')
    <h1 class="text-2xl font-bold mb-2">Value My Car</h1>
    <p class="text-gray-500 mb-6">Get a free instant estimate of your car's market value.</p>

    <form method="POST" action="{{ route('valuation.estimate') }}" class="grid gap-4 bg-white border rounded p-6 max-w-xl">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <input name="make" placeholder="Make" class="border rounded px-3 py-2" required>
            <input name="model" placeholder="Model" class="border rounded px-3 py-2" required>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <input name="year" type="number" placeholder="Year" class="border rounded px-3 py-2" required>
            <input name="mileage" type="number" placeholder="Mileage" class="border rounded px-3 py-2" required>
        </div>
        <label class="text-sm">Condition
            <select name="condition" class="border rounded px-3 py-2 w-full" required>
                <option value="excellent">Excellent</option>
                <option value="good">Good</option>
                <option value="fair">Fair</option>
                <option value="poor">Poor</option>
            </select>
        </label>
        <button class="bg-blue-700 text-white rounded py-2">Get Estimate</button>
    </form>
@endsection
