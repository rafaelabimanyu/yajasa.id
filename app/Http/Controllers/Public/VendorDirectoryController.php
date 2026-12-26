<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ServiceArea;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorDirectoryController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = trim((string) $request->query('category', ''));
        $areaSlug = trim((string) $request->query('area', ''));
        $sort = (string) $request->query('sort', 'rating');

        $baseQuery = Vendor::query()
            ->verified()
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('categories', fn ($sq) => $sq->where('categories.slug', $categorySlug)))
            ->when($areaSlug !== '', fn ($q) => $q->whereHas('serviceAreas', fn ($sq) => $sq->where('service_areas.slug', $areaSlug)));

        $totals = [
            'vendors' => (clone $baseQuery)->count(),
            'team_members' => (int) (clone $baseQuery)->sum('team_size'),
            'has_demo' => (clone $baseQuery)->where('is_demo', true)->exists(),
        ];

        $vendors = (clone $baseQuery)
            // Kolom publik aman: TIDAK memuat user.phone, user.email, atau base_address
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
                'verified_at',
            ])
            ->with([
                'categories:id,name,slug',
                'serviceAreas:id,name,city,slug',
            ]);

        match ($sort) {
            'terbaru' => $vendors->orderByDesc('verified_at')->orderByDesc('id'),
            'pengalaman' => $vendors->orderByDesc('completed_orders_count')->orderByDesc('rating_avg'),
            default => $vendors->orderByDesc('rating_avg')->orderByDesc('completed_orders_count')->orderBy('id'),
        };

        $vendors = $vendors->paginate(15)->withQueryString();
        $categories = Category::query()->active()->get(['id', 'name', 'slug']);
        $areas = ServiceArea::query()->active()->get(['id', 'name', 'city', 'slug']);

        return view('public.vendors.index', compact(
            'vendors',
            'categories',
            'areas',
            'totals',
            'categorySlug',
            'areaSlug',
            'sort',
        ));
    }

    public function show(string $slug): View
    {
        $vendor = Vendor::query()
            ->verified()
            // Kolom publik aman: TIDAK memuat user.phone, user.email, atau base_address
            ->select([
                'id',
                'owner_name',
                'business_name',
                'slug',
                'team_size',
                'service_hours',
                'bio',
                'verification_status',
                'verified_at',
                'rating_avg',
                'rating_count',
                'completed_orders_count',
                'is_demo',
            ])
            ->where('slug', $slug)
            ->with([
                'categories:id,name,slug',
                'serviceAreas:id,name,city,slug',
                'publishedReviews' => fn ($q) => $q->select(['id', 'vendor_id', 'reviewer_name', 'rating', 'comment', 'created_at'])->latest(),
            ])
            ->firstOrFail();

        return view('public.vendors.show', compact('vendor'));
    }
}
