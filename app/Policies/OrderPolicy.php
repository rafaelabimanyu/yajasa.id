<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isMitra()) {
            $vendorId = $user->vendor?->id;

            return $vendorId !== null && $order->assigned_vendor_id === $vendorId;
        }

        return $order->customer_user_id !== null && $order->customer_user_id === $user->id;
    }

    public function manage(User $user, Order $order): bool
    {
        return $user->isAdmin() && $user->is_active;
    }
}
