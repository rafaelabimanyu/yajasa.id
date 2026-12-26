<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ServiceArea;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $categories = Category::query()
            ->active()
            ->when($keyword !== '', fn ($q) => $q->where(function ($sub) use ($keyword): void {
                $sub->where('name', 'like', "%{$keyword}%")
                    ->orWhere('short_description', 'like', "%{$keyword}%");
            }))
            ->withCount([
                'vendors as verified_vendors_count' => fn ($q) => $q->where('verification_status', VerificationStatus::Verified->value),
            ])
            ->get();

        return view('public.categories.index', compact('categories', 'keyword'));
    }

    public function show(Request $request, string $slug): View
    {
        $category = Category::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $areaSlug = trim((string) $request->query('area', ''));
        $areas = ServiceArea::query()->active()->get();

        $vendors = Vendor::query()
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
            ->whereHas('categories', fn ($q) => $q->where('categories.id', $category->id))
            ->when($areaSlug !== '', fn ($q) => $q->whereHas('serviceAreas', fn ($sq) => $sq->where('service_areas.slug', $areaSlug)))
            ->with([
                'categories:id,name,slug',
                'serviceAreas:id,name,city,slug',
            ])
            ->orderByDesc('rating_avg')
            ->orderByDesc('completed_orders_count')
            ->paginate(12)
            ->withQueryString();

        $activeAreaNames = ServiceArea::query()
            ->active()
            ->whereHas('vendors', fn ($q) => $q
                ->where('verification_status', VerificationStatus::Verified->value)
                ->whereHas('categories', fn ($cq) => $cq->where('categories.id', $category->id)))
            ->pluck('name')
            ->all();

        return view('public.categories.show', compact('category', 'areas', 'areaSlug', 'vendors', 'activeAreaNames'));
    }
}
