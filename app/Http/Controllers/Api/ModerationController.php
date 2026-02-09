<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveListing;
use App\Http\Requests\SuspendListingRequest;
use App\Models\Listing;
use App\Services\ModerationService;
use Illuminate\Http\JsonResponse;

class ModerationController extends Controller
{
    public function __construct(protected ModerationService $moderationService)
    {
        $this->middleware('auth:sanctum');
    }
    public function pendingListings(): JsonResponse
    {
        $this->authorize('isAdmin', auth()->user());

        $listings = $this->moderationService->getPendingListings();
        return response()->json($listings);
    }
    public function approve(ApproveListing $request, Listing $listing): JsonResponse
    {
        $this->authorize('approve', $listing);

        $approved = $this->moderationService->approveListing(
            $listing,
            auth()->user(),
            $request->input('reason')
        );

        return response()->json([
            'message' => 'Listing approved.',
            'data' => $approved,
        ]);
    }
    public function reject(ApproveListing $request, Listing $listing): JsonResponse
    {
        $this->authorize('approve', $listing);

        $rejected = $this->moderationService->rejectListing(
            $listing,
            auth()->user(),
            $request->input('reason', 'No reason provided')
        );

        return response()->json([
            'message' => 'Listing rejected.',
            'data' => $rejected,
        ]);
    }
    public function suspend(SuspendListingRequest $request, Listing $listing): JsonResponse
    {
        $this->authorize('suspend', $listing);

        $suspended = $this->moderationService->suspendListing(
            $listing,
            auth()->user(),
            $request->input('reason')
        );

        return response()->json([
            'message' => 'Listing suspended.',
            'data' => $suspended,
        ]);
    }
    public function logs(): JsonResponse
    {
        $this->authorize('isAdmin', auth()->user());

        $logs = $this->moderationService->getModerationLogs();
        return response()->json($logs);
    }
    public function history(Listing $listing): JsonResponse
    {
        $this->authorize('isAdmin', auth()->user());

        $history = $this->moderationService->getModelModerationHistory('Listing', $listing->id);
        return response()->json($history);
    }
}
