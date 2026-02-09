<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Listing;
use App\Services\ListingService;
use Illuminate\Http\JsonResponse;

class ListingController extends Controller
{
    public function __construct(protected ListingService $listingService)
    {
    }

    /**
     * Display a listing of listings.
     */
    public function index(): JsonResponse
    {
        $listings = Listing::approved()
            ->with(['provider', 'category', 'images'])
            ->latest()
            ->paginate(12);

        $listings->getCollection()->each(fn ($l) => $l->provider?->makeHidden(['email', 'email_verified_at']));

        return response()->json($listings);
    }

    /**
     * Store a newly created listing.
     */
    public function store(StoreListingRequest $request): JsonResponse
    {
        $listing = $this->listingService->createListing(
            array_merge(
                $request->validated(),
                ['user_id' => auth()->id()]
            )
        );

        $listing->load(['provider', 'category', 'images']);
        $listing->provider?->makeHidden(['email', 'email_verified_at']);

        return response()->json([
            'message' => 'Listing created successfully. Pending approval.',
            'data' => $listing,
        ], 201);
    }

    /**
     * Display the specified listing.
     */
    public function show(Listing $listing): JsonResponse
    {
        $this->authorize('view', $listing);

        $listing->load(['provider', 'category', 'images', 'enquiries']);
        $listing->provider?->makeHidden(['email', 'email_verified_at']);

        return response()->json($listing);
    }

    /**
     * Update the specified listing.
     */
    public function update(UpdateListingRequest $request, Listing $listing): JsonResponse
    {
        $this->authorize('update', $listing);

        $updated = $this->listingService->updateListing($listing, $request->validated());
        $updated->load(['provider', 'category', 'images']);
        $updated->provider?->makeHidden(['email', 'email_verified_at']);

        return response()->json([
            'message' => 'Listing updated successfully.',
            'data' => $updated,
        ]);
    }

    /**
     * Remove the specified listing.
     */
    public function destroy(Listing $listing): JsonResponse
    {
        $this->authorize('delete', $listing);

        $this->listingService->deleteListing($listing);

        return response()->json(['message' => 'Listing deleted successfully.']);
    }

    /**
     * Get listings by the authenticated provider.
     */
    public function myListings(): JsonResponse
    {
        $listings = auth()->user()->listings()
            ->with(['provider', 'category', 'images', 'enquiries'])
            ->latest()
            ->paginate(12);

        $listings->getCollection()->each(fn ($l) => $l->provider?->makeHidden(['email', 'email_verified_at']));

        return response()->json($listings);
    }

    /**
     * Get featured listings.
     */
    public function featured(): JsonResponse
    {
        $listings = $this->listingService->getFeaturedListings(6);
        $listings->each(fn ($l) => $l->provider?->makeHidden(['email', 'email_verified_at']));
        return response()->json($listings);
    }
}
