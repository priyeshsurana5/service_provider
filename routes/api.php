<?php

use App\Http\Controllers\Api\ListingController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\EnquiryController;
use App\Http\Controllers\Api\ModerationController;
use Illuminate\Support\Facades\Route;

// Public API routes
Route::get('/listings/featured', [ListingController::class, 'featured']);
Route::resource('listings', ListingController::class)->only(['index', 'show'])->names('api.listings');
Route::get('/search', [SearchController::class, 'search']);
Route::get('/categories', [SearchController::class, 'categories']);

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    // Provider listings
    Route::post('/listings', [ListingController::class, 'store']);
    Route::put('/listings/{listing}', [ListingController::class, 'update']);
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy']);
    Route::get('/my-listings', [ListingController::class, 'myListings']);

    // Enquiries
    Route::get('/enquiries', [EnquiryController::class, 'index']);
    Route::post('/listings/{listing}/enquire', [EnquiryController::class, 'store']);
    Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show']);
    Route::post('/enquiries/{enquiry}/mark-replied', [EnquiryController::class, 'markReplied']);
    Route::post('/enquiries/{enquiry}/close', [EnquiryController::class, 'close']);

    // Admin moderation
    Route::middleware('can:isAdmin,App\Models\User')->prefix('admin')->group(function () {
        Route::get('/pending', [ModerationController::class, 'pendingListings']);
        Route::post('/listings/{listing}/approve', [ModerationController::class, 'approve']);
        Route::post('/listings/{listing}/reject', [ModerationController::class, 'reject']);
        Route::post('/listings/{listing}/suspend', [ModerationController::class, 'suspend']);
        Route::get('/logs', [ModerationController::class, 'logs']);
        Route::get('/listings/{listing}/history', [ModerationController::class, 'history']);
    });
});
