<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\AssignmentStatus;
use App\Models\OrderAssignment;
use App\Models\User;

class OrderAssignmentPolicy
{
    public function view(User $user, OrderAssignment $assignment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isMitra() && $user->vendor?->id === $assignment->vendor_id;
    }

    public function respond(User $user, OrderAssignment $assignment): bool
    {
        return $user->isMitra()
            && $user->is_active
            && $user->vendor?->id === $assignment->vendor_id
            && $assignment->status === AssignmentStatus::Offered
            && ! $assignment->expires_at->isPast();
    }

    public function updateWork(User $user, OrderAssignment $assignment): bool
    {
        return $user->isMitra()
            && $user->is_active
            && $user->vendor?->id === $assignment->vendor_id
            && $assignment->status === AssignmentStatus::Accepted;
    }

    public function viewEvidence(User $user, OrderAssignment $assignment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isMitra()
            && $user->vendor?->id === $assignment->vendor_id
            && in_array($assignment->status, [
                AssignmentStatus::Offered,
                AssignmentStatus::Accepted,
                AssignmentStatus::Completed,
            ], true);
    }
}
