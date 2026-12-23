<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealerController extends Controller
{
    public function index(Request $request)
    {
        $dealers = Dealer::withCount('carListings')
            ->when($request->boolean('verified_only'), fn ($q) => $q->where('is_verified', true))
            ->orderByDesc('is_verified')
            ->paginate(12);

        return view('dealers.index', compact('dealers'));
    }

    public function show(Dealer $dealer)
    {
        $dealer->load(['carListings.primaryImage', 'reviews.author']);
        $dealer->load(['carListings' => fn ($q) => $q->where('status', 'available')]);

        return view('dealers.show', compact('dealer'));
    }

    public function create()
    {
        return view('dealers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'cover_photo' => ['nullable', 'image', 'max:6144'],
        ]);

        $paths = [];
        if ($request->hasFile('logo')) {
            $paths['logo_path'] = $request->file('logo')->store('dealers/logos', 'public');
        }
        if ($request->hasFile('cover_photo')) {
            $paths['cover_photo_path'] = $request->file('cover_photo')->store('dealers/covers', 'public');
        }

        $dealer = Auth::user()->dealer()->create(collect($data)->except(['logo', 'cover_photo'])->all() + $paths);
        Auth::user()->update(['role' => 'dealer']);

        return redirect()->route('dealers.show', $dealer)
            ->with('status', 'Application submitted. An admin will review and verify your dealer profile.');
    }
}
