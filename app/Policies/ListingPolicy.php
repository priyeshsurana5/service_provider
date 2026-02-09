<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    /**
     * Determine if the user can view any listings.
     */
    public function viewAny(?User $user): bool
    {
        return true; // Anyone can browse listings
    }

    /**
     * Determine if the user can view a listing.
     */
    public function view(?User $user, Listing $listing): bool
    {
        // Anyone can view approved listings
        if ($listing->status === 'approved') {
            return true;
        }

        // Users can view their own listings in any status
        if ($user && $user->id === $listing->user_id) {
            return true;
        }

        // Admins can view any listing
        if ($user && $user->isAdmin()) {
            return true;
        }

        return false;
    }

    /**
     * Determine if the user can create listings.
     */
    public function create(User $user): bool
    {
        return $user->isProvider();
    }

    /**
     * Determine if the user can update a listing.
     */
    public function update(User $user, Listing $listing): bool
    {
        // Only the owner can update
        if ($user->id !== $listing->user_id) {
            return false;
        }

        // Can only update draft or pending listings
        return in_array($listing->status, ['draft', 'pending']);
    }

    /**
     * Determine if the user can delete a listing.
     */
    public function delete(User $user, Listing $listing): bool
    {
        // Only the owner can delete
        if ($user->id !== $listing->user_id) {
            return false;
        }

        // Can only delete draft listings
        return $listing->status === 'draft';
    }

    /**
     * Determine if the user can approve a listing.
     */
    public function approve(User $user, Listing $listing): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can suspend a listing.
     */
    public function suspend(User $user, Listing $listing): bool
    {
        return $user->isAdmin();
    }
}
