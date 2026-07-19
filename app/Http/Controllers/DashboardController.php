<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $myListings = $user->carListings()->latest()->take(5)->get();
        $myFinancing = $user->financingApplications()->latest()->take(5)->get();
        $myInsurance = $user->insurancePolicies()->latest()->take(5)->get();
        $myInquiries = $user->inquiries()->latest()->take(5)->get();

        return view('dashboard', compact('myListings', 'myFinancing', 'myInsurance', 'myInquiries'));
    }
}
