<?php

namespace App\Services;

use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Support\Facades\Storage;

class ListingService
{
    /**
     * Create a new listing.
     */
    public function createListing(array $data): Listing
    {
        $data['status'] = 'pending'; // Listings start as pending approval

        $listing = Listing::create($data);

        // Handle attached images if provided
        if (isset($data['images']) && is_array($data['images'])) {
            $this->attachImages($listing, $data['images']);
        }

        return $listing;
    }

    /**
     * Update an existing listing.
     */
    public function updateListing(Listing $listing, array $data): Listing
    {
        // Only allow updating if listing is draft or pending
        if (!in_array($listing->status, ['draft', 'pending'])) {
            throw new \Exception('Can only update draft or pending listings.');
        }

        $listing->update($data);

        // Handle image updates
        if (isset($data['images']) && is_array($data['images'])) {
            $this->attachImages($listing, $data['images']);
        }

        return $listing;
    }

    /**
     * Attach images to a listing.
     */
    public function attachImages(Listing $listing, array $images): void
    {
        foreach ($images as $index => $image) {
            // Store the image file
            if (is_object($image) && method_exists($image, 'store')) {
                $path = $image->store("listings/{$listing->id}", 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image' => $path,
                    'sort_order' => $index,
                ]);
            }
        }
    }

    /**
     * Delete a listing and its images.
     */
    public function deleteListing(Listing $listing): bool
    {
        // Delete images from storage
        foreach ($listing->images as $image) {
            if (Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }
        }

        return $listing->delete();
    }

    /**
     * Search listings with various filters.
     */
    public function searchListings(array $filters = [])
    {
        $query = Listing::approved();

        // Keyword search
        if (isset($filters['keywords']) && !empty($filters['keywords'])) {
            $query->search($filters['keywords']);
        }

        // Category filter
        if (isset($filters['category_id']) && $filters['category_id'] > 0) {
            $query->inCategory($filters['category_id']);
        }

        // Location filter
        if (isset($filters['city']) && !empty($filters['city'])) {
            $query->inLocation($filters['city'], $filters['suburb'] ?? null);
        }

        // Price range filter
        if (isset($filters['min_price'], $filters['max_price'])) {
            $query->withinPriceRange($filters['min_price'], $filters['max_price']);
        }

        // Sort by
        if (isset($filters['sort_by'])) {
            switch ($filters['sort_by']) {
                case 'oldest':
                    $query->oldest();
                    break;
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        return $query->with(['provider', 'category', 'images'])->paginate(12);
    }

    /**
     * Get featured listings (for homepage).
     */
    public function getFeaturedListings(int $limit = 6)
    {
        return Listing::approved()
            ->latest()
            ->with(['provider', 'category', 'images'])
            ->limit($limit)
            ->get();
    }
}
