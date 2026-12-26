<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AssignmentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'vendor_id',
    'assigned_by',
    'attempt_no',
    'rotation_round',
    'status',
    'offered_at',
    'expires_at',
    'responded_at',
    'reject_reason',
])]
class OrderAssignment extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'attempt_no' => 'integer',
            'rotation_round' => 'integer',
            'status' => AssignmentStatus::class,
            'offered_at' => 'datetime',
            'expires_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [
            AssignmentStatus::Offered->value,
            AssignmentStatus::Accepted->value,
        ]);
    }

    public function scopeExpiredOffers(Builder $query): Builder
    {
        return $query
            ->where('status', AssignmentStatus::Offered->value)
            ->where('expires_at', '<=', now());
    }

    public function isExpired(): bool
    {
        return $this->status === AssignmentStatus::Offered && $this->expires_at->isPast();
    }
}
