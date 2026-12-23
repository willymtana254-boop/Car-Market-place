<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\FinancingApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinancingApplicationController extends Controller
{
    public function index()
    {
        $applications = Auth::user()->financingApplications()->with('listing')->latest()->paginate(10);

        return view('financing.index', compact('applications'));
    }

    public function create(CarListing $listing)
    {
        return view('financing.create', compact('listing'));
    }

    public function store(Request $request, CarListing $listing)
    {
        $data = $request->validate([
            'financing_type' => ['required', 'in:purchase,logbook,import'],
            'requested_amount' => ['required', 'numeric', 'min:0'],
            'down_payment' => ['required', 'numeric', 'min:0'],
            'loan_term_months' => ['required', 'integer', 'min:6', 'max:96'],
            'monthly_income' => ['nullable', 'numeric', 'min:0'],
            'employment_status' => ['nullable', 'string', 'max:100'],
        ]);

        $application = $listing->financingApplications()->create($data + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('financing.show', $application)
            ->with('status', 'Financing application submitted.');
    }

    public function show(FinancingApplication $financingApplication)
    {
        abort_unless($financingApplication->user_id === Auth::id(), 403);
        $financingApplication->load('listing');

        return view('financing.show', ['application' => $financingApplication]);
    }
}
