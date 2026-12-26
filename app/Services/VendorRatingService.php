<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Vendor;
use Illuminate\Support\Facades\DB;

class VendorRatingService
{
    public function recalculate(Vendor $vendor): Vendor
    {
        return DB::transaction(function () use ($vendor): Vendor {
            $locked = Vendor::query()->lockForUpdate()->findOrFail($vendor->id);

            $stats = $locked->publishedReviews()
                ->selectRaw('COUNT(*) as total_count, COALESCE(AVG(rating), 0) as avg_rating')
                ->first();

            $locked->rating_count = (int) ($stats->total_count ?? 0);
            $locked->rating_avg = $locked->rating_count > 0
                ? round((float) $stats->avg_rating, 2)
                : 0.00;
            $locked->save();

            return $locked;
        });
    }
}
