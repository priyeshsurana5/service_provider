<?php

namespace App\Policies;

use App\Models\Enquiry;
use App\Models\User;

class EnquiryPolicy
{
    /**
     * Determine if the user can view any enquiries.
     */
    public function viewAny(User $user): bool
    {
        return $user->isProvider() || $user->isCustomer();
    }

    /**
     * Determine if the user can view an enquiry.
     */
    public function view(User $user, Enquiry $enquiry): bool
    {
        // Customer can view their own enquiries
        if ($user->id === $enquiry->customer_id) {
            return true;
        }

        // Provider can view enquiries sent to them
        if ($user->id === $enquiry->provider_id) {
            return true;
        }

        // Admins can view all enquiries
        return $user->isAdmin();
    }

    /**
     * Determine if the user can create an enquiry.
     */
    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    /**
     * Determine if the user can update an enquiry.
     */
    public function update(User $user, Enquiry $enquiry): bool
    {
        // Only the customer who created it can update (before it's being viewed)
        return $user->id === $enquiry->customer_id && $enquiry->status === 'open';
    }

    /**
     * Determine if the user can delete an enquiry.
     */
    public function delete(User $user, Enquiry $enquiry): bool
    {
        // Only the customer who created it can delete
        return $user->id === $enquiry->customer_id;
    }
}
