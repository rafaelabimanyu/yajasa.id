<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

#[Fillable([
    'order_id',
    'actor_id',
    'actor_role',
    'action',
    'from_status',
    'to_status',
    'note',
    'meta',
    'ip_address',
    'user_agent',
    'created_at',
])]
class OrderLog extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(static function (): void {
            throw new LogicException('order_logs bersifat append-only dan tidak boleh diubah.');
        });

        static::deleting(static function (): void {
            throw new LogicException('order_logs bersifat append-only dan tidak boleh dihapus.');
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
