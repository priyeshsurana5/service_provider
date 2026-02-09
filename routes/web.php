<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes();
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [ListingController::class, 'search'])->name('listings.search');

Route::middleware('auth')->group(function () {

    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/my-listings', [ListingController::class, 'myListings'])->name('listings.my-listings');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');


    Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::post('/listings/{listing}/enquire', [EnquiryController::class, 'store'])->name('enquiries.store');
    Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::post('/enquiries/{enquiry}/mark-replied', [EnquiryController::class, 'markReplied'])->name('enquiries.mark-replied');
    Route::post('/enquiries/{enquiry}/close', [EnquiryController::class, 'close'])->name('enquiries.close');

 
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/pending', [AdminController::class, 'pendingListings'])->name('pending');
        Route::get('/listings/{listing}/moderate', [AdminController::class, 'moderateListing'])->name('moderate-listing');
        Route::post('/listings/{listing}/approve', [AdminController::class, 'approve'])->name('approve');
        Route::post('/listings/{listing}/reject', [AdminController::class, 'reject'])->name('reject');
        Route::post('/listings/{listing}/suspend', [AdminController::class, 'suspend'])->name('suspend');
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
        Route::resource('categories', AdminCategoryController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])->names('categories');
    });
});


Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');
