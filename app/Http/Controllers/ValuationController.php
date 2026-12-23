<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ValuationController extends Controller
{
    public function create()
    {
        return view('valuation.create');
    }

    /**
     * Very simple placeholder valuation: depreciate a rough base price by age and mileage.
     * Swap this for a real market-data API (e.g. an internal pricing model trained on your
     * own sold-listing data) when you have volume to calibrate against.
     */
    public function estimate(Request $request)
    {
        $data = $request->validate([
            'make' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1990', 'max:'.(date('Y') + 1)],
            'mileage' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'in:excellent,good,fair,poor'],
        ]);

        $age = max(0, (int) date('Y') - (int) $data['year']);
        $basePrice = 25000; // placeholder base; replace with a real make/model price table
        $ageFactor = max(0.25, 1 - ($age * 0.07));
        $mileageFactor = max(0.5, 1 - ($data['mileage'] / 300000));
        $conditionFactor = match ($data['condition']) {
            'excellent' => 1.1,
            'good' => 1.0,
            'fair' => 0.85,
            'poor' => 0.65,
        };

        $estimate = round($basePrice * $ageFactor * $mileageFactor * $conditionFactor, -2);
        $low = round($estimate * 0.9, -2);
        $high = round($estimate * 1.1, -2);

        return view('valuation.result', array_merge($data, compact('estimate', 'low', 'high')));
    }
}
