<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Vendor;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $orderStats = [
            'new' => Order::query()->status(OrderStatus::New)->count(),
            'awaiting_partner' => Order::query()->status(OrderStatus::AwaitingPartner)->count(),
            'routing_exhausted' => Order::query()->status(OrderStatus::RoutingExhausted)->count(),
            'in_progress' => Order::query()->whereIn('status', [OrderStatus::Accepted->value, OrderStatus::InProgress->value])->count(),
            'completed' => Order::query()->status(OrderStatus::Completed)->count(),
        ];

        $vendorStats = [
            'pending' => Vendor::query()->where('verification_status', VerificationStatus::Pending->value)->count(),
            'verified' => Vendor::query()->where('verification_status', VerificationStatus::Verified->value)->count(),
            'rejected' => Vendor::query()->where('verification_status', VerificationStatus::Rejected->value)->count(),
            'suspended' => Vendor::query()->where('verification_status', VerificationStatus::Suspended->value)->count(),
        ];

        $pendingVendors = Vendor::query()
            ->where('verification_status', VerificationStatus::Pending->value)
            ->with(['categories:id,name', 'serviceAreas:id,name'])
            ->latest()
            ->limit(5)
            ->get();

        $recentOrders = Order::query()
            ->with(['category:id,name', 'serviceArea:id,name'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('orderStats', 'vendorStats', 'pendingVendors', 'recentOrders'));
    }
}
