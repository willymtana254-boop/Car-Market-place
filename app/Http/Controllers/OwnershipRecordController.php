<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use Illuminate\Http\Request;

class OwnershipRecordController extends Controller
{
    public function index(CarListing $listing)
    {
        $records = $listing->ownershipRecords;

        if (request()->wantsJson()) {
            return response()->json($records);
        }

        return view('ownership.index', compact('listing', 'records'));
    }

    public function store(Request $request, CarListing $listing)
    {
        abort_unless(
            $request->user()->id === $listing->user_id || $request->user()->role === 'admin',
            403
        );

        $data = $request->validate([
            'owner_name' => ['required', 'string', 'max:255'],
            'owned_from' => ['required', 'date'],
            'owned_to' => ['nullable', 'date', 'after_or_equal:owned_from'],
            'event_type' => ['required', 'in:registration,transfer,accident,service,inspection'],
            'notes' => ['nullable', 'string'],
        ]);

        $listing->ownershipRecords()->create($data);

        return back()->with('status', 'Ownership history updated.');
    }
}
