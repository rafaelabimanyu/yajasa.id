<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AssignmentStatus;
use App\Enums\OrderStatus;
use App\Services\OrderCodeService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'ticket_code',
    'customer_user_id',
    'category_id',
    'service_area_id',
    'preferred_vendor_slug',
    'customer_name',
    'customer_phone',
    'customer_phone_last4',
    'customer_email',
    'address_detail',
    'address_landmark',
    'problem_summary',
    'preferred_schedule',
    'estimate_min',
    'estimate_max',
    'evidence_path',
])]
class Order extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'preferred_schedule' => 'datetime',
            'estimate_min' => 'integer',
            'estimate_max' => 'integer',
            'final_price' => 'integer',
            'contact_unlocked_at' => 'datetime',
            'status' => OrderStatus::class,
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public static function generateTicketCode(): string
    {
        return app(OrderCodeService::class)->generate();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function serviceArea(): BelongsTo
    {
        return $this->belongsTo(ServiceArea::class);
    }

    public function assignedVendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'assigned_vendor_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(OrderAssignment::class)
            ->whereIn('status', [AssignmentStatus::Offered->value, AssignmentStatus::Accepted->value])
            ->latestOfMany('id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(OrderLog::class)->orderBy('created_at');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function scopeStatus(Builder $query, OrderStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }

    public function scopeNeedsRouting(Builder $query): Builder
    {
        return $query->whereIn('status', [
            OrderStatus::New->value,
            OrderStatus::RoutingExhausted->value,
        ]);
    }
}
