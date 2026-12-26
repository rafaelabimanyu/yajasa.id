<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'owner_name',
    'business_name',
    'slug',
    'team_size',
    'base_address',
    'service_hours',
    'bio',
    'is_available',
    'is_demo',
])]
class Vendor extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'team_size' => 'integer',
            'verification_status' => VerificationStatus::class,
            'verified_at' => 'datetime',
            'is_available' => 'boolean',
            'rating_avg' => 'decimal:2',
            'rating_count' => 'integer',
            'completed_orders_count' => 'integer',
            'last_assigned_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function serviceAreas(): BelongsToMany
    {
        return $this->belongsToMany(ServiceArea::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class);
    }

    public function assignedOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'assigned_vendor_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function publishedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_published', true);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verification_status', VerificationStatus::Verified->value);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function scopeEligibleForRotation(Builder $query, int $categoryId, int $serviceAreaId): Builder
    {
        return $query
            ->verified()
            ->available()
            ->whereHas('user', fn (Builder $q) => $q->where('is_active', true))
            ->whereHas('categories', fn (Builder $q) => $q->where('categories.id', $categoryId))
            ->whereHas('serviceAreas', fn (Builder $q) => $q->where('service_areas.id', $serviceAreaId))
            ->orderByRaw('CASE WHEN last_assigned_at IS NULL THEN 0 ELSE 1 END ASC')
            ->orderBy('last_assigned_at')
            ->orderByDesc('rating_avg')
            ->orderBy('id');
    }
}
