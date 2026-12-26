<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mitra;

use App\Enums\AssignmentStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $vendor = $user?->vendor()->with([
            'categories:id,name,slug',
            'serviceAreas:id,name,city,slug',
        ])->first();

        $activeOffers = collect();
        $ongoingAssignments = collect();
        $recentAssignments = collect();

        if ($vendor !== null) {
            $activeOffers = $vendor->assignments()
                ->where('status', AssignmentStatus::Offered->value)
                ->with(['order.category:id,name', 'order.serviceArea:id,name,city'])
                ->orderBy('expires_at')
                ->get();

            $ongoingAssignments = $vendor->assignments()
                ->where('status', AssignmentStatus::Accepted->value)
                ->with(['order.category:id,name', 'order.serviceArea:id,name,city'])
                ->latest('responded_at')
                ->get();

            $recentAssignments = $vendor->assignments()
                ->whereIn('status', [
                    AssignmentStatus::Completed->value,
                    AssignmentStatus::Rejected->value,
                    AssignmentStatus::TimedOut->value,
                    AssignmentStatus::Cancelled->value,
                ])
                ->with(['order.category:id,name', 'order.serviceArea:id,name,city'])
                ->latest('id')
                ->limit(10)
                ->get();
        }

        return view('mitra.dashboard', compact(
            'user',
            'vendor',
            'activeOffers',
            'ongoingAssignments',
            'recentAssignments',
        ));
    }
}
