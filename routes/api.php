<?php

use App\Http\Controllers\CarListingController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\FinancingApplicationController;
use App\Http\Controllers\InsurancePolicyController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\OwnershipRecordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (JSON) - reuses the same controllers as the web UI.
|--------------------------------------------------------------------------
*/

Route::get('/listings', [CarListingController::class, 'index']);
Route::get('/listings/compare', [CarListingController::class, 'compare']);
Route::get('/listings/{listing}', [CarListingController::class, 'show']);
Route::get('/listings/{listing}/ownership-history', [OwnershipRecordController::class, 'index']);
Route::get('/dealers', [DealerController::class, 'index']);
Route::get('/dealers/{dealer}', [DealerController::class, 'show']);
Route::get('/mechanics', [MechanicController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::post('/listings', [CarListingController::class, 'store']);
    Route::put('/listings/{listing}', [CarListingController::class, 'update']);
    Route::delete('/listings/{listing}', [CarListingController::class, 'destroy']);

    Route::post('/listings/{listing}/financing', [FinancingApplicationController::class, 'store']);
    Route::post('/listings/{listing}/insurance', [InsurancePolicyController::class, 'store']);
});
