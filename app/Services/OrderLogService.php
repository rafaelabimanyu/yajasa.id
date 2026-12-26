<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\OrderLog;
use App\Models\User;
use Illuminate\Http\Request;

class OrderLogService
{
    /**
     * Catat entri audit trail append-only ke order_logs.
     *
     * @param  array<string, mixed>  $meta
     */
    public function record(
        Order $order,
        string $action,
        ?string $fromStatus = null,
        ?string $toStatus = null,
        ?string $note = null,
        array $meta = [],
        ?User $actor = null,
        ?string $actorRole = null,
        ?Request $request = null,
    ): OrderLog {
        $resolvedRole = $actorRole ?? ($actor?->role?->value ?? 'system');

        return OrderLog::query()->create([
            'order_id' => $order->id,
            'actor_id' => $actor?->id,
            'actor_role' => $resolvedRole,
            'action' => $action,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'note' => $note !== null ? mb_substr($note, 0, 500) : null,
            'meta' => $meta !== [] ? $meta : null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request !== null ? mb_substr((string) $request->userAgent(), 0, 255) : null,
        ]);
    }

    /**
     * Tandai potensi upaya bypass (misalnya nomor HP disisipkan pada alasan penolakan/catatan).
     */
    public function flagIfBypassSuspected(
        Order $order,
        string $text,
        string $source,
        ?User $actor = null,
        ?Request $request = null,
    ): bool {
        if (! preg_match('/(?:\+62|62|0)8[0-9\-\s]{7,13}/', $text)) {
            return false;
        }

        $this->record(
            order: $order,
            action: 'bypass_flag',
            fromStatus: $order->status?->value,
            toStatus: $order->status?->value,
            note: "Terdeteksi pola nomor telepon pada {$source}.",
            meta: ['source' => $source],
            actor: $actor,
            request: $request,
        );

        return true;
    }
}
