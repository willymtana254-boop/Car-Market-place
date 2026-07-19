<?php

use App\Http\Controllers\CarListingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\FinancingApplicationController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\InsurancePolicyController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\OwnershipRecordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::get('/', [CarListingController::class, 'home'])->name('home');

// Car listings
Route::get('/listings', [CarListingController::class, 'index'])->name('listings.index');
Route::get('/listings/compare', [CarListingController::class, 'compare'])->name('listings.compare');
Route::get('/listings/{listing}', [CarListingController::class, 'show'])->name('listings.show');

// Dealers (public)
Route::get('/dealers', [DealerController::class, 'index'])->name('dealers.index');
Route::get('/dealers/{dealer}', [DealerController::class, 'show'])->name('dealers.show');

// Mechanics (public)
Route::get('/mechanics', [MechanicController::class, 'index'])->name('mechanics.index');
Route::get('/mechanics/{mechanic}', [MechanicController::class, 'show'])->name('mechanics.show');

// Ownership records (public read)
Route::get('/listings/{listing}/ownership', [OwnershipRecordController::class, 'index'])->name('ownership.index');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Listings (create/edit/delete)
    Route::get('/listings/create', [CarListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [CarListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [CarListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [CarListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [CarListingController::class, 'destroy'])->name('listings.destroy');

    // Dealer application
    Route::get('/dealers/create', [DealerController::class, 'create'])->name('dealers.create');
    Route::post('/dealers', [DealerController::class, 'store'])->name('dealers.store');

    // Mechanic application
    Route::get('/mechanics/create', [MechanicController::class, 'create'])->name('mechanics.create');
    Route::post('/mechanics', [MechanicController::class, 'store'])->name('mechanics.store');

    // Financing
    Route::get('/financing', [FinancingApplicationController::class, 'index'])->name('financing.index');
    Route::get('/listings/{listing}/financing/create', [FinancingApplicationController::class, 'create'])->name('financing.create');
    Route::post('/listings/{listing}/financing', [FinancingApplicationController::class, 'store'])->name('financing.store');
    Route::get('/financing/{financingApplication}', [FinancingApplicationController::class, 'show'])->name('financing.show');

    // Insurance
    Route::get('/insurance', [InsurancePolicyController::class, 'index'])->name('insurance.index');
    Route::get('/listings/{listing}/insurance/create', [InsurancePolicyController::class, 'create'])->name('insurance.create');
    Route::post('/listings/{listing}/insurance', [InsurancePolicyController::class, 'store'])->name('insurance.store');
    Route::get('/insurance/{insurancePolicy}', [InsurancePolicyController::class, 'show'])->name('insurance.show');

    // Inquiries
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::post('/listings/{listing}/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

    // Ownership records (write)
    Route::post('/listings/{listing}/ownership', [OwnershipRecordController::class, 'store'])->name('ownership.store');

    // Reviews
    Route::post('/dealers/{dealer}/reviews', [ReviewController::class, 'storeForDealer'])->name('reviews.dealer');
    Route::post('/mechanics/{mechanic}/reviews', [ReviewController::class, 'storeForMechanic'])->name('reviews.mechanic');
});

require __DIR__.'/auth.php';