<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Services\ModerationService;
use App\Http\Requests\ApproveListing;
use App\Http\Requests\SuspendListingRequest;

class AdminController extends Controller
{
    public function __construct(protected ModerationService $moderationService)
    {
        $this->middleware('auth');
    }

    /**
     * Show admin dashboard.
     */
    public function dashboard()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $pendingCount = Listing::where('status', 'pending')->count();
        $approvedCount = Listing::where('status', 'approved')->count();
        $suspendedCount = Listing::where('status', 'suspended')->count();

        return view('admin.dashboard', [
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'suspendedCount' => $suspendedCount,
        ]);
    }
    public function pendingListings()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $listings = $this->moderationService->getPendingListings(20);

        return view('admin.pending-listings', ['listings' => $listings]);
    }
    public function moderateListing(Listing $listing)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $history = $this->moderationService->getModelModerationHistory('Listing', $listing->id);

        return view('admin.moderate-listing', [
            'listing' => $listing->load(['provider', 'category', 'images']),
            'history' => $history,
        ]);
    }
    public function approve(ApproveListing $request, Listing $listing)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $this->moderationService->approveListing(
            $listing,
            auth()->user(),
            $request->input('reason')
        );

        return back()->with('success', 'Listing approved.');
    }
    public function reject(ApproveListing $request, Listing $listing)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $this->moderationService->rejectListing(
            $listing,
            auth()->user(),
            $request->input('reason', 'No reason provided')
        );

        return back()->with('success', 'Listing rejected.');
    }
    public function suspend(SuspendListingRequest $request, Listing $listing)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $this->moderationService->suspendListing(
            $listing,
            auth()->user(),
            $request->input('reason')
        );

        return back()->with('success', 'Listing suspended.');
    }
    public function logs()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $logs = $this->moderationService->getModerationLogs(50);

        return view('admin.logs', ['logs' => $logs]);
    }
}
