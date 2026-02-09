<?php

namespace App\Services;

use App\Models\AdminActionLog;
use App\Models\Listing;
use App\Models\User;

class ModerationService
{
    /**
     * Approve a listing.
     */
    public function approveListing(Listing $listing, User $admin, ?string $reason = null): Listing
    {
        if (!$admin->isAdmin()) {
            throw new \Exception('Only admins can approve listings.');
        }

        $listing->update(['status' => 'approved']);
        AdminActionLog::create([
            'admin_id' => $admin->id,
            'action' => 'approve',
            'model_type' => 'Listing',
            'model_id' => $listing->id,
            'reason' => $reason,
        ]);

        return $listing;
    }
    public function rejectListing(Listing $listing, User $admin, string $reason): Listing
    {
        if (!$admin->isAdmin()) {
            throw new \Exception('Only admins can reject listings.');
        }

        $listing->update(['status' => 'pending']);

        // Log the action
        AdminActionLog::create([
            'admin_id' => $admin->id,
            'action' => 'reject',
            'model_type' => 'Listing',
            'model_id' => $listing->id,
            'reason' => $reason,
        ]);

        return $listing;
    }
    public function suspendListing(Listing $listing, User $admin, string $reason): Listing
    {
        if (!$admin->isAdmin()) {
            throw new \Exception('Only admins can suspend listings.');
        }

        $listing->update(['status' => 'suspended']);

        // Log the action
        AdminActionLog::create([
            'admin_id' => $admin->id,
            'action' => 'suspend',
            'model_type' => 'Listing',
            'model_id' => $listing->id,
            'reason' => $reason,
        ]);

        return $listing;
    }
    public function getPendingListings(int $perPage = 20)
    {
        return Listing::where('status', 'pending')
            ->with(['provider', 'category', 'images'])
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get moderation logs.
     */
    public function getModerationLogs(int $perPage = 50)
    {
        return AdminActionLog::with(['admin'])
            ->latest()
            ->paginate($perPage);
    }
    public function getModelModerationHistory(string $modelType, int $modelId)
    {
        return AdminActionLog::forModel($modelType, $modelId)
            ->with(['admin'])
            ->latest()
            ->get();
    }
}
