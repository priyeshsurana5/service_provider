<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\Listing;
use App\Models\User;

class EnquiryService
{
    /**
     * Create an enquiry from a customer.
     */
    public function createEnquiry(User $customer, Listing $listing, array $data): Enquiry
    {
        if (!$customer->isCustomer()) {
            throw new \Exception('Only customers can create enquiries.');
        }

        if ($listing->status !== 'approved') {
            throw new \Exception('Cannot enquire about unapproved listings.');
        }

        return Enquiry::create([
            'customer_id' => $customer->id,
            'provider_id' => $listing->provider_id,
            'listing_id' => $listing->id,
            'subject' => $data['subject'] ?? 'Enquiry about ' . $listing->title,
            'message' => $data['message'],
            'status' => 'open',
        ]);
    }

    /**
     * Check if a customer has already enquired about a listing.
     */
    public function hasCustomerEnquiredAboutListing(User $customer, Listing $listing): bool
    {
        return Enquiry::where('customer_id', $customer->id)
            ->where('listing_id', $listing->id)
            ->exists();
    }

    /**
     * Get enquiries for a provider.
     */
    public function getProviderEnquiries(User $provider, int $perPage = 15)
    {
        if (!$provider->isProvider()) {
            throw new \Exception('Only providers can have enquiries.');
        }

        return Enquiry::forProvider($provider->id)
            ->with(['customer', 'listing'])
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get enquiries from a customer.
     */
    public function getCustomerEnquiries(User $customer, int $perPage = 15)
    {
        if (!$customer->isCustomer()) {
            throw new \Exception('Only customers can have enquiries.');
        }

        return Enquiry::fromCustomer($customer->id)
            ->with(['provider', 'listing'])
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Mark enquiry as replied by updating its status.
     */
    public function markAsReplied(Enquiry $enquiry): Enquiry
    {
        $enquiry->markAsReplied();
        return $enquiry;
    }

    /**
     * Close an enquiry.
     */
    public function closeEnquiry(Enquiry $enquiry): Enquiry
    {
        $enquiry->update(['status' => 'closed']);
        return $enquiry;
    }
}
