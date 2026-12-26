<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ServiceArea;
use App\Models\Vendor;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->withCount([
                'vendors as verified_vendors_count' => fn ($q) => $q->where('verification_status', VerificationStatus::Verified->value),
            ])
            ->get();

        $areas = ServiceArea::query()->active()->get();

        $featuredVendors = Vendor::query()
            ->verified()
            ->select([
                'id',
                'owner_name',
                'business_name',
                'slug',
                'team_size',
                'verification_status',
                'rating_avg',
                'rating_count',
                'completed_orders_count',
                'is_demo',
            ])
            ->with([
                'categories:id,name,slug',
                'serviceAreas:id,name,city,slug',
            ])
            ->orderByDesc('rating_avg')
            ->orderByDesc('completed_orders_count')
            ->orderBy('id')
            ->limit(5)
            ->get();

        $stats = [
            'categories_count' => $categories->count(),
            'areas_count' => $areas->count(),
            'vendors_count' => Vendor::query()->verified()->count(),
            'team_total' => (int) Vendor::query()->verified()->sum('team_size'),
            'has_demo_data' => Vendor::query()->verified()->where('is_demo', true)->exists(),
        ];

        return view('public.home', compact('categories', 'areas', 'featuredVendors', 'stats'));
    }
}
