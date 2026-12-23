<?php

namespace App\Http\Controllers;

use App\Models\CarImage;
use App\Models\CarListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CarListingController extends Controller
{
    public function home()
    {
        $featured = CarListing::with(['primaryImage', 'dealer'])
            ->where('status', 'available')
            ->orderByDesc('is_verified')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        $verifiedCount = CarListing::where('is_verified', true)->where('status', 'available')->count();

        return view('home', compact('featured', 'verifiedCount'));
    }

    public function index(Request $request)
    {
        $listings = CarListing::with(['primaryImage', 'dealer'])
            ->search($request->query('q'))
            ->priceBetween($request->query('min_price'), $request->query('max_price'))
            ->when($request->filled('make'), fn ($q) => $q->where('make', $request->query('make')))
            ->when($request->filled('condition'), fn ($q) => $q->where('condition', $request->query('condition')))
            ->verifiedOnly($request->boolean('verified_only'))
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
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'max:5120'],
        ]);

        $listing = Auth::user()->carListings()->create(collect($data)->except('photos')->all() + [
            'dealer_id' => Auth::user()->dealer?->id,
        ]);

        $this->storePhotos($listing, $request->file('photos', []));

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
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'max:5120'],
        ]);

        $listing->update(collect($data)->except('photos')->all());
        $this->storePhotos($listing, $request->file('photos', []));

        return redirect()->route('listings.show', $listing)->with('status', 'Listing updated.');
    }

    public function destroy(CarListing $listing)
    {
        $this->authorizeOwner($listing);
        $listing->delete();

        return redirect()->route('listings.index')->with('status', 'Listing removed.');
    }

    public function deletePhoto(CarListing $listing, CarImage $image)
    {
        $this->authorizeOwner($listing);
        abort_unless($image->car_listing_id === $listing->id, 404);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('status', 'Photo removed.');
    }

    protected function storePhotos(CarListing $listing, array $photos): void
    {
        $hasPrimary = $listing->images()->where('is_primary', true)->exists();

        foreach ($photos as $index => $photo) {
            $path = $photo->store('listings/'.$listing->id, 'public');

            $listing->images()->create([
                'path' => $path,
                'is_primary' => ! $hasPrimary && $index === 0,
            ]);
        }
    }

    protected function authorizeOwner(CarListing $listing): void
    {
        abort_unless(Auth::id() === $listing->user_id, 403);
    }
}
