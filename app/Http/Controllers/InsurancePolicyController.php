<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\InsurancePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InsurancePolicyController extends Controller
{
    public function index()
    {
        $policies = Auth::user()->insurancePolicies()->with('listing')->latest()->paginate(10);

        return view('insurance.index', compact('policies'));
    }

    public function create(CarListing $listing)
    {
        return view('insurance.create', compact('listing'));
    }

    public function store(Request $request, CarListing $listing)
    {
        $data = $request->validate([
            'provider_name' => ['nullable', 'string', 'max:255'],
            'coverage_type' => ['required', 'in:third_party,comprehensive,collision'],
            'start_date' => ['nullable', 'date'],
        ]);

        // Simple placeholder premium estimate: 4% of listing price per year for comprehensive,
        // 2.5% for collision, 1% for third-party. Replace with a real insurer rate API.
        $rateByType = ['third_party' => 0.01, 'collision' => 0.025, 'comprehensive' => 0.04];
        $estimatedPremium = round((float) $listing->price * $rateByType[$data['coverage_type']], 2);

        $policy = $listing->insurancePolicies()->create($data + [
            'user_id' => Auth::id(),
            'premium_amount' => $estimatedPremium,
            'status' => 'quoted',
        ]);

        return redirect()->route('insurance.show', $policy)
            ->with('status', 'Insurance quote generated.');
    }

    public function show(InsurancePolicy $insurancePolicy)
    {
        abort_unless($insurancePolicy->user_id === Auth::id(), 403);
        $insurancePolicy->load('listing');

        return view('insurance.show', ['policy' => $insurancePolicy]);
    }
}
