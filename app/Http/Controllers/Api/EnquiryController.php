<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use App\Models\Listing;
use App\Services\EnquiryService;
use Illuminate\Http\JsonResponse;

class EnquiryController extends Controller
{
    public function __construct(protected EnquiryService $enquiryService)
    {
    }

  
    public function index(): JsonResponse
    {
        $user = auth()->user();

        if ($user->isProvider()) {
            $enquiries = $this->enquiryService->getProviderEnquiries($user);
        } elseif ($user->isCustomer()) {
            $enquiries = $this->enquiryService->getCustomerEnquiries($user);
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($enquiries);
    }

    /**
     * Store a new enquiry.
     */
    public function store(StoreEnquiryRequest $request, Listing $listing): JsonResponse
    {
        $this->authorize('view', $listing);

        $customer = auth()->user();
        if ($this->enquiryService->hasCustomerEnquiredAboutListing($customer, $listing)) {
            return response()->json([
                'message' => 'You have already enquired about this listing.',
            ], 422);
        }

        $enquiry = $this->enquiryService->createEnquiry(
            $customer,
            $listing,
            $request->validated()
        );

        return response()->json([
            'message' => 'Enquiry sent successfully.',
            'data' => $enquiry->load(['customer', 'provider', 'listing']),
        ], 201);
    }
    public function show(Enquiry $enquiry): JsonResponse
    {
        $this->authorize('view', $enquiry);

        return response()->json($enquiry->load(['customer', 'provider', 'listing']));
    }
    public function markReplied(Enquiry $enquiry): JsonResponse
    {
        $this->authorize('view', $enquiry);

        if (auth()->id() !== $enquiry->provider_id) {
            return response()->json(['message' => 'Only the provider can mark as replied.'], 403);
        }

        $this->enquiryService->markAsReplied($enquiry);

        return response()->json([
            'message' => 'Enquiry marked as replied.',
            'data' => $enquiry,
        ]);
    }
    public function close(Enquiry $enquiry): JsonResponse
    {
        $this->authorize('delete', $enquiry);

        $this->enquiryService->closeEnquiry($enquiry);

        return response()->json(['message' => 'Enquiry closed.']);
    }
}
