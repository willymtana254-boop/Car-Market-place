<?php

use App\Http\Controllers\CarListingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\FinancingApplicationController;
use App\Http\Controllers\ImportRequestController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\InsurancePolicyController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\OwnershipRecordController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ValuationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [CarListingController::class, 'home'])->name('home');

// Public browsing + price comparison
Route::get('/listings', [CarListingController::class, 'index'])->name('listings.index');
Route::get('/listings/compare', [CarListingController::class, 'compare'])->name('listings.compare');
Route::get('/listings/{listing}', [CarListingController::class, 'show'])->name('listings.show');

// Public directories
Route::get('/dealers', [DealerController::class, 'index'])->name('dealers.index');
Route::get('/dealers/{dealer}', [DealerController::class, 'show'])->name('dealers.show');
Route::get('/mechanics', [MechanicController::class, 'index'])->name('mechanics.index');
Route::get('/mechanics/{mechanic}', [MechanicController::class, 'show'])->name('mechanics.show');

// Vehicle ownership history (public lookup)
Route::get('/listings/{listing}/ownership-history', [OwnershipRecordController::class, 'index'])->name('ownership.index');

// Value My Car (public estimator, cars360-style)
Route::get('/value-my-car', [ValuationController::class, 'create'])->name('valuation.create');
Route::post('/value-my-car', [ValuationController::class, 'estimate'])->name('valuation.estimate');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Sellers manage their own listings (with photo uploads)
    Route::get('/my-listings/create', [CarListingController::class, 'create'])->name('listings.create');
    Route::post('/my-listings', [CarListingController::class, 'store'])->name('listings.store');
    Route::get('/my-listings/{listing}/edit', [CarListingController::class, 'edit'])->name('listings.edit');
    Route::put('/my-listings/{listing}', [CarListingController::class, 'update'])->name('listings.update');
    Route::delete('/my-listings/{listing}', [CarListingController::class, 'destroy'])->name('listings.destroy');
    Route::delete('/my-listings/{listing}/photos/{image}', [CarListingController::class, 'deletePhoto'])->name('listings.photos.destroy');

    // Financing (purchase / logbook / import)
    Route::get('/listings/{listing}/financing/apply', [FinancingApplicationController::class, 'create'])->name('financing.create');
    Route::post('/listings/{listing}/financing', [FinancingApplicationController::class, 'store'])->name('financing.store');
    Route::get('/my-financing-applications', [FinancingApplicationController::class, 'index'])->name('financing.index');
    Route::get('/financing-applications/{financingApplication}', [FinancingApplicationController::class, 'show'])->name('financing.show');

    // Insurance
    Route::get('/listings/{listing}/insurance/apply', [InsurancePolicyController::class, 'create'])->name('insurance.create');
    Route::post('/listings/{listing}/insurance', [InsurancePolicyController::class, 'store'])->name('insurance.store');
    Route::get('/my-insurance-policies', [InsurancePolicyController::class, 'index'])->name('insurance.index');
    Route::get('/insurance-policies/{insurancePolicy}', [InsurancePolicyController::class, 'show'])->name('insurance.show');

    // Ownership transfer recording (seller/dealer/admin)
    Route::post('/listings/{listing}/ownership-history', [OwnershipRecordController::class, 'store'])->name('ownership.store');

    // Import a Car
    Route::get('/import-a-car', [ImportRequestController::class, 'create'])->name('imports.create');
    Route::post('/import-a-car', [ImportRequestController::class, 'store'])->name('imports.store');
    Route::get('/my-import-requests', [ImportRequestController::class, 'index'])->name('imports.index');
    Route::get('/import-requests/{importRequest}', [ImportRequestController::class, 'show'])->name('imports.show');

    // Inquiries
    Route::post('/listings/{listing}/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
    Route::get('/my-inquiries', [InquiryController::class, 'index'])->name('inquiries.index');

    // Reviews
    Route::post('/dealers/{dealer}/reviews', [ReviewController::class, 'storeForDealer'])->name('reviews.dealer.store');
    Route::post('/mechanics/{mechanic}/reviews', [ReviewController::class, 'storeForMechanic'])->name('reviews.mechanic.store');

    // Verification applications (with logo / cover / profile photo uploads)
    Route::get('/become-a-dealer', [DealerController::class, 'create'])->name('dealers.create');
    Route::post('/become-a-dealer', [DealerController::class, 'store'])->name('dealers.store');
    Route::get('/become-a-mechanic', [MechanicController::class, 'create'])->name('mechanics.create');
    Route::post('/become-a-mechanic', [MechanicController::class, 'store'])->name('mechanics.store');
});

// Provided by "php artisan breeze:install" — login, register, password reset, etc.
if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}
