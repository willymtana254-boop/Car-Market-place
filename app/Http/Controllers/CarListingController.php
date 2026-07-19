<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarListingController extends Controller
{
    public function home()
    {
        $featured = CarListing::with(['primaryImage', 'dealer'])
            ->where('status', 'available')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('featured'));
    }

    public function index(Request $request)
    {
        $listings = CarListing::with(['primaryImage', 'dealer'])
            ->search($request->query('q'))
            ->priceBetween($request->query('min_price'), $request->query('max_price'))
            ->when($request->filled('make'), fn ($q) => $q->where('make', $request->query('make')))
            ->when($request->filled('condition'), fn ($q) => $q->where('condition', $request->query('condition')))
            ->where('status', 'available')
            ->orderBy($request->query('sort', 'created_at'), $request->query('direction', 'desc'))
            ->paginate(12)
            ->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($listings);
        }

        return view('listings.index', compact('listings'));
    }

    public function compare(Request $request)
    {
        $ids = (array) $request->query('ids', []);

        $listings = CarListing::with(['images', 'dealer', 'seller'])
            ->whereIn('id', $ids)
            ->get();

        if ($request->wantsJson()) {
            return response()->json($listings);
        }

        return view('listings.compare', compact('listings'));
    }

    public function show(CarListing $listing)
    {
        $listing->load(['images', 'dealer', 'seller', 'ownershipRecords']);

        // Simple "similar price range" comparison suggestions
        $similar = CarListing::where('id', '!=', $listing->id)
            ->where('status', 'available')
            ->whereBetween('price', [$listing->price * 0.85, $listing->price * 1.15])
            ->take(4)
            ->get();

        return view('listings.show', compact('listing', 'similar'));
    }

    public function create()
    {
        return view('listings.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'make' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1950', 'max:'.(date('Y') + 1)],
            'condition' => ['required', 'in:new,used'],
            'price' => ['required', 'numeric', 'min:0'],
            'vin' => ['nullable', 'string', 'max:32', 'unique:car_listings,vin'],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'transmission' => ['nullable', 'string', 'max:50'],
            'fuel_type' => ['nullable', 'string', 'max:50'],
            'body_type' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $listing = Auth::user()->carListings()->create($data + [
            'dealer_id' => Auth::user()->dealer?->id,
        ]);

        return redirect()->route('listings.show', $listing)->with('status', 'Listing created.');
    }

    public function edit(CarListing $listing)
    {
        $this->authorizeOwner($listing);

        return view('listings.edit', compact('listing'));
    }

    public function update(Request $request, CarListing $listing)
    {
        $this->authorizeOwner($listing);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,pending,sold'],
            'description' => ['nullable', 'string'],
            'mileage' => ['nullable', 'integer', 'min:0'],
        ]);

        $listing->update($data);

        return redirect()->route('listings.show', $listing)->with('status', 'Listing updated.');
    }

    public function destroy(CarListing $listing)
    {
        $this->authorizeOwner($listing);
        $listing->delete();

        return redirect()->route('listings.index')->with('status', 'Listing removed.');
    }

    protected function authorizeOwner(CarListing $listing): void
    {
        abort_unless(Auth::id() === $listing->user_id, 403);
    }
}
