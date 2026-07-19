<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Auth::user()->inquiries()->with('listing')->latest()->paginate(10);

        return view('inquiries.index', compact('inquiries'));
    }

    public function store(Request $request, CarListing $listing)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $listing->inquiries()->create($data + [
            'buyer_id' => Auth::id(),
            'status' => 'open',
        ]);

        return back()->with('status', 'Your message has been sent to the seller.');
    }
}
