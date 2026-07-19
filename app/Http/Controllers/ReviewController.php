<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function storeForDealer(Request $request, Dealer $dealer)
    {
        $data = $this->validated($request);
        $dealer->reviews()->create($data + ['user_id' => Auth::id()]);

        return back()->with('status', 'Review submitted.');
    }

    public function storeForMechanic(Request $request, Mechanic $mechanic)
    {
        $data = $this->validated($request);
        $mechanic->reviews()->create($data + ['user_id' => Auth::id()]);

        return back()->with('status', 'Review submitted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
