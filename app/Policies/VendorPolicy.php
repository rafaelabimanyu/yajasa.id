<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\Vendor;

class VendorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Vendor $vendor): bool
    {
        return $user->isAdmin() || ($user->isMitra() && $vendor->user_id === $user->id);
    }

    public function update(User $user, Vendor $vendor): bool
    {
        return $user->isMitra() && $user->is_active && $vendor->user_id === $user->id;
    }

    public function verify(User $user, Vendor $vendor): bool
    {
        return $user->isAdmin() && $user->is_active;
    }
}
