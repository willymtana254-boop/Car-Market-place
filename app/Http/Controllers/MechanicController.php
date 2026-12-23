<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MechanicController extends Controller
{
    public function index(Request $request)
    {
        $mechanics = Mechanic::when($request->boolean('verified_only'), fn ($q) => $q->where('is_verified', true))
            ->orderByDesc('is_verified')
            ->paginate(12);

        return view('mechanics.index', compact('mechanics'));
    }

    public function show(Mechanic $mechanic)
    {
        $mechanic->load('reviews.author');

        return view('mechanics.show', compact('mechanic'));
    }

    public function create()
    {
        return view('mechanics.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'business_name' => ['nullable', 'string', 'max:255'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'years_experience' => ['nullable', 'integer', 'min:0'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('mechanics', 'public')
            : null;

        $mechanic = Auth::user()->mechanic()->create(collect($data)->except('photo')->all() + [
            'photo_path' => $photoPath,
        ]);
        Auth::user()->update(['role' => 'mechanic']);

        return redirect()->route('mechanics.show', $mechanic)
            ->with('status', 'Application submitted. An admin will review and verify your mechanic profile.');
    }
}
