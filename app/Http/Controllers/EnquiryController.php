<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use App\Models\Listing;
use App\Services\EnquiryService;

class EnquiryController extends Controller
{
    public function __construct(protected EnquiryService $enquiryService)
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $user = auth()->user();

        if ($user->isProvider()) {
            $enquiries = $this->enquiryService->getProviderEnquiries($user, 15);
            $view = 'enquiries.provider-inbox';
        } elseif ($user->isCustomer()) {
            $enquiries = $this->enquiryService->getCustomerEnquiries($user, 15);
            $view = 'enquiries.customer-sent';
        } else {
            abort(403);
        }

        return view($view, ['enquiries' => $enquiries]);
    }
    public function show(Enquiry $enquiry)
    {
        $this->authorize('view', $enquiry);

        return view('enquiries.show', [
            'enquiry' => $enquiry->load(['customer', 'provider', 'listing']),
        ]);
    }
    public function store(StoreEnquiryRequest $request, Listing $listing)
    {
        $this->authorize('view', $listing);

        $customer = auth()->user();
        if ($this->enquiryService->hasCustomerEnquiredAboutListing($customer, $listing)) {
            return back()->with('error', 'You have already enquired about this listing.');
        }

        $this->enquiryService->createEnquiry($customer, $listing, $request->validated());

        return back()->with('success', 'Enquiry sent successfully!');
    }
    public function markReplied(Enquiry $enquiry)
    {
        $this->authorize('view', $enquiry);

        if (auth()->id() !== $enquiry->provider_id) {
            abort(403);
        }

        $this->enquiryService->markAsReplied($enquiry);

        return back()->with('success', 'Enquiry marked as replied.');
    }
    public function close(Enquiry $enquiry)
    {
        $this->authorize('delete', $enquiry);

        $this->enquiryService->closeEnquiry($enquiry);

        return back()->with('success', 'Enquiry closed.');
    }
}
