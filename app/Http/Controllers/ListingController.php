<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Category;
use App\Models\Listing;
use App\Services\ListingService;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function __construct(protected ListingService $listingService)
    {
        $this->middleware('auth')->except(['index', 'show', 'search']);
        $this->middleware('can:create,App\Models\Listing')->only(['create', 'store']);
    }
    public function search(Request $request)
    {
        $filters = [
            'keywords' => $request->input('keywords'),
            'category_id' => $request->input('category_id'),
            'city' => $request->input('city'),
            'suburb' => $request->input('suburb'),
            'min_price' => $request->input('min_price'),
            'max_price' => $request->input('max_price'),
            'sort_by' => $request->input('sort_by', 'newest'),
        ];

        $listings = $this->listingService->searchListings($filters);
        $categories = Category::all();

        return view('listings.search', [
            'listings' => $listings,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }
    public function create()
    {
        $categories = Category::all();
        return view('listings.create', ['categories' => $categories]);
    }
    public function store(StoreListingRequest $request)
    {
        $listing = $this->listingService->createListing(
            array_merge(
                $request->validated(),
                ['user_id' => auth()->id()]
            )
        );

        return redirect()->route('listings.show', $listing)
            ->with('success', 'Listing created! It\'s pending approval.');
    }
    public function show(Listing $listing)
    {
        $this->authorize('view', $listing);

        $canEnquire = auth()->check() && auth()->user()->isCustomer();
        $hasEnquired = false;

        if ($canEnquire) {
            $hasEnquired = $listing->enquiries()
                ->where('customer_id', auth()->id())
                ->exists();
        }

        return view('listings.show', [
            'listing' => $listing->load(['provider', 'category', 'images']),
            'canEnquire' => $canEnquire,
            'hasEnquired' => $hasEnquired,
        ]);
    }
    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);
        $categories = Category::all();

        return view('listings.edit', [
            'listing' => $listing,
            'categories' => $categories,
        ]);
    }
    public function update(UpdateListingRequest $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        $this->listingService->updateListing($listing, $request->validated());

        return redirect()->route('listings.show', $listing)
            ->with('success', 'Listing updated successfully.');
    }
    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);

        $this->listingService->deleteListing($listing);

        return redirect()->route('home')
            ->with('success', 'Listing deleted.');
    }
    public function myListings()
    {
        $listings = auth()->user()->listings()
            ->with(['category', 'images', 'enquiries'])
            ->latest()
            ->paginate(12);

        return view('listings.my-listings', ['listings' => $listings]);
    }
}
