<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AssignmentStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\User;
use App\Models\Vendor;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderRoutingService
{
    public function __construct(
        private readonly OrderLogService $logService,
    ) {}

    /**
     * Tugaskan satu mitra tunggal (auto round-robin atau manual override admin).
     */
    public function assignNext(
        Order $order,
        ?User $actor = null,
        ?Vendor $manualVendor = null,
        ?string $reason = null,
        ?Request $request = null,
    ): ?OrderAssignment {
        return DB::transaction(function () use ($order, $actor, $manualVendor, $reason, $request): ?OrderAssignment {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->assignments()->active()->exists()) {
                throw new DomainException('Pesanan masih memiliki penawaran atau penugasan aktif.');
            }

            if (! in_array($lockedOrder->status, [OrderStatus::New, OrderStatus::AwaitingPartner, OrderStatus::RoutingExhausted], true)) {
                throw new DomainException('Status pesanan saat ini tidak dapat diarahkan ke mitra baru.');
            }

            $currentRound = max(1, (int) $lockedOrder->assignments()->max('rotation_round'));

            return $this->assignNextLocked(
                order: $lockedOrder,
                round: $currentRound,
                actor: $actor,
                manualVendor: $manualVendor,
                reason: $reason,
                request: $request,
            );
        });
    }

    /**
     * Naikkan putaran rotasi setelah kandidat habis dan coba tugaskan ulang.
     */
    public function resetRoundAndAssign(
        Order $order,
        User $actor,
        string $reason,
        ?Request $request = null,
    ): ?OrderAssignment {
        return DB::transaction(function () use ($order, $actor, $reason, $request): ?OrderAssignment {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->assignments()->active()->exists()) {
                throw new DomainException('Tidak dapat mereset putaran saat masih ada penawaran aktif.');
            }

            if (! in_array($lockedOrder->status, [OrderStatus::RoutingExhausted, OrderStatus::New], true)) {
                throw new DomainException('Reset putaran hanya diizinkan pada pesanan dengan kandidat habis atau baru.');
            }

            $nextRound = max(1, (int) $lockedOrder->assignments()->max('rotation_round')) + 1;
            $fromStatus = $lockedOrder->status->value;

            $this->logService->record(
                order: $lockedOrder,
                action: 'round_reset',
                fromStatus: $fromStatus,
                toStatus: $fromStatus,
                note: $reason,
                meta: ['rotation_round' => $nextRound],
                actor: $actor,
                request: $request,
            );

            return $this->assignNextLocked(
                order: $lockedOrder,
                round: $nextRound,
                actor: $actor,
                request: $request,
            );
        });
    }

    /**
     * Mitra menerima penawaran tunggal dan membuka kontak pelanggan.
     */
    public function acceptOffer(OrderAssignment $assignment, User $actor, ?Request $request = null): OrderAssignment
    {
        return DB::transaction(function () use ($assignment, $actor, $request): OrderAssignment {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($assignment->order_id);
            $lockedAssignment = OrderAssignment::query()->lockForUpdate()->findOrFail($assignment->id);

            $vendorId = $actor->vendor?->id;
            if ($vendorId === null || $lockedAssignment->vendor_id !== $vendorId) {
                throw new DomainException('Penawaran ini bukan milik akun mitra Anda.');
            }

            if ($lockedAssignment->status !== AssignmentStatus::Offered) {
                throw new DomainException('Penawaran ini sudah tidak aktif atau telah diproses.');
            }

            if ($lockedAssignment->expires_at->isPast()) {
                throw new DomainException('Batas waktu respons penawaran telah berakhir.');
            }

            $alreadyAccepted = $lockedOrder->assignments()
                ->where('status', AssignmentStatus::Accepted->value)
                ->where('id', '!=', $lockedAssignment->id)
                ->exists();

            if ($alreadyAccepted || $lockedOrder->status !== OrderStatus::AwaitingPartner) {
                throw new DomainException('Pesanan sudah diterima mitra lain atau berubah status.');
            }

            $fromStatus = $lockedOrder->status->value;
            $now = now();

            $lockedAssignment->status = AssignmentStatus::Accepted;
            $lockedAssignment->responded_at = $now;
            $lockedAssignment->save();

            $lockedOrder->status = OrderStatus::Accepted;
            $lockedOrder->assigned_vendor_id = $vendorId;
            $lockedOrder->contact_unlocked_at = $now;
            $lockedOrder->save();

            $this->logService->record(
                order: $lockedOrder,
                action: 'offer_accepted',
                fromStatus: $fromStatus,
                toStatus: OrderStatus::Accepted->value,
                note: 'Mitra menerima penugasan.',
                meta: ['assignment_id' => $lockedAssignment->id, 'vendor_id' => $vendorId],
                actor: $actor,
                request: $request,
            );

            $this->logService->record(
                order: $lockedOrder,
                action: 'contact_unmasked',
                fromStatus: OrderStatus::Accepted->value,
                toStatus: OrderStatus::Accepted->value,
                note: 'Kontak pelanggan dibuka khusus untuk mitra penerima.',
                meta: ['assignment_id' => $lockedAssignment->id, 'vendor_id' => $vendorId],
                actor: $actor,
                request: $request,
            );

            return $lockedAssignment;
        });
    }

    /**
     * Mitra menolak penawaran tunggal dan (jika aktif) otomatis rotasi ke kandidat berikutnya.
     */
    public function rejectOffer(
        OrderAssignment $assignment,
        User $actor,
        string $reason,
        ?Request $request = null,
    ): ?OrderAssignment {
        return DB::transaction(function () use ($assignment, $actor, $reason, $request): ?OrderAssignment {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($assignment->order_id);
            $lockedAssignment = OrderAssignment::query()->lockForUpdate()->findOrFail($assignment->id);

            $vendorId = $actor->vendor?->id;
            if ($vendorId === null || $lockedAssignment->vendor_id !== $vendorId) {
                throw new DomainException('Penawaran ini bukan milik akun mitra Anda.');
            }

            if ($lockedAssignment->status !== AssignmentStatus::Offered) {
                throw new DomainException('Penawaran ini sudah tidak aktif.');
            }

            $fromStatus = $lockedOrder->status->value;

            $lockedAssignment->status = AssignmentStatus::Rejected;
            $lockedAssignment->responded_at = now();
            $lockedAssignment->reject_reason = mb_substr(trim($reason), 0, 255);
            $lockedAssignment->save();

            $lockedOrder->assigned_vendor_id = null;
            $lockedOrder->save();

            $this->logService->record(
                order: $lockedOrder,
                action: 'offer_rejected',
                fromStatus: $fromStatus,
                toStatus: $fromStatus,
                note: $lockedAssignment->reject_reason,
                meta: ['assignment_id' => $lockedAssignment->id, 'vendor_id' => $vendorId],
                actor: $actor,
                request: $request,
            );

            $this->logService->flagIfBypassSuspected($lockedOrder, $reason, 'reject_reason', $actor, $request);

            if ((bool) config('yajasa.routing.auto_rotate_on_reject', true)) {
                return $this->assignNextLocked($lockedOrder, $lockedAssignment->rotation_round);
            }

            return null;
        });
    }

    /**
     * Kedaluwarsakan seluruh offer yang melewati expires_at dan rotasi otomatis.
     *
     * @return array{expired: int, rotated: int, exhausted: int}
     */
    public function expireOffers(): array
    {
        $summary = ['expired' => 0, 'rotated' => 0, 'exhausted' => 0];
        $expiredIds = OrderAssignment::query()->expiredOffers()->pluck('id');

        foreach ($expiredIds as $assignmentId) {
            DB::transaction(function () use ($assignmentId, &$summary): void {
                $preview = OrderAssignment::query()->find($assignmentId);
                if ($preview === null) {
                    return;
                }

                $lockedOrder = Order::query()->lockForUpdate()->find($preview->order_id);
                $lockedAssignment = OrderAssignment::query()->lockForUpdate()->find($assignmentId);

                if ($lockedOrder === null || $lockedAssignment === null) {
                    return;
                }

                if ($lockedAssignment->status !== AssignmentStatus::Offered || ! $lockedAssignment->expires_at->isPast()) {
                    return;
                }

                $fromStatus = $lockedOrder->status->value;
                $lockedAssignment->status = AssignmentStatus::TimedOut;
                $lockedAssignment->responded_at = now();
                $lockedAssignment->save();

                $lockedOrder->assigned_vendor_id = null;
                $lockedOrder->save();

                $this->logService->record(
                    order: $lockedOrder,
                    action: 'offer_timed_out',
                    fromStatus: $fromStatus,
                    toStatus: $fromStatus,
                    note: 'Batas waktu respons mitra berakhir.',
                    meta: ['assignment_id' => $lockedAssignment->id, 'vendor_id' => $lockedAssignment->vendor_id],
                    actorRole: 'system',
                );

                $summary['expired']++;

                if ((bool) config('yajasa.routing.auto_rotate_on_timeout', true)) {
                    $next = $this->assignNextLocked($lockedOrder, $lockedAssignment->rotation_round);
                    if ($next !== null) {
                        $summary['rotated']++;
                    } else {
                        $summary['exhausted']++;
                    }
                }
            });
        }

        return $summary;
    }

    /**
     * Batalkan seluruh penawaran offered milik mitra yang ditolak/ditangguhkan admin lalu rotasi.
     */
    public function cancelActiveOffersForVendor(
        Vendor $vendor,
        ?User $actor = null,
        string $reason = 'Mitra ditangguhkan atau dinonaktifkan oleh admin.',
    ): int {
        $count = 0;
        $assignmentIds = $vendor->assignments()
            ->where('status', AssignmentStatus::Offered->value)
            ->pluck('id');

        foreach ($assignmentIds as $assignmentId) {
            DB::transaction(function () use ($assignmentId, $actor, $reason, &$count): void {
                $preview = OrderAssignment::query()->find($assignmentId);
                if ($preview === null) {
                    return;
                }

                $lockedOrder = Order::query()->lockForUpdate()->find($preview->order_id);
                $lockedAssignment = OrderAssignment::query()->lockForUpdate()->find($assignmentId);

                if ($lockedOrder === null || $lockedAssignment === null || $lockedAssignment->status !== AssignmentStatus::Offered) {
                    return;
                }

                $fromStatus = $lockedOrder->status->value;
                $lockedAssignment->status = AssignmentStatus::Cancelled;
                $lockedAssignment->responded_at = now();
                $lockedAssignment->reject_reason = mb_substr($reason, 0, 255);
                $lockedAssignment->save();

                $lockedOrder->assigned_vendor_id = null;
                $lockedOrder->save();

                $this->logService->record(
                    order: $lockedOrder,
                    action: 'offer_cancelled',
                    fromStatus: $fromStatus,
                    toStatus: $fromStatus,
                    note: $reason,
                    meta: ['assignment_id' => $lockedAssignment->id, 'vendor_id' => $lockedAssignment->vendor_id],
                    actor: $actor,
                );

                $this->assignNextLocked($lockedOrder, $lockedAssignment->rotation_round, $actor);
                $count++;
            });
        }

        return $count;
    }

    /**
     * Perbarui progres pekerjaan mitra (accepted -> in_progress -> completed).
     */
    public function updateWorkStatus(
        OrderAssignment $assignment,
        User $actor,
        OrderStatus $targetStatus,
        ?int $finalPrice = null,
        ?string $evidencePath = null,
        ?string $note = null,
        ?Request $request = null,
    ): Order {
        return DB::transaction(function () use ($assignment, $actor, $targetStatus, $finalPrice, $evidencePath, $note, $request): Order {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($assignment->order_id);
            $lockedAssignment = OrderAssignment::query()->lockForUpdate()->findOrFail($assignment->id);

            $vendorId = $actor->vendor?->id;
            if ($vendorId === null || $lockedAssignment->vendor_id !== $vendorId) {
                throw new DomainException('Penugasan ini bukan milik akun mitra Anda.');
            }

            if ($lockedAssignment->status !== AssignmentStatus::Accepted) {
                throw new DomainException('Status penugasan tidak mengizinkan perubahan pekerjaan.');
            }

            if (! in_array($targetStatus, [OrderStatus::InProgress, OrderStatus::Completed], true) || ! $lockedOrder->status->canTransitionTo($targetStatus)) {
                throw new DomainException('Transisi status pekerjaan tidak valid.');
            }

            $fromStatus = $lockedOrder->status->value;
            $lockedOrder->status = $targetStatus;

            if ($evidencePath !== null) {
                $lockedOrder->evidence_path = $evidencePath;
            }

            if ($targetStatus === OrderStatus::Completed) {
                $lockedOrder->completed_at = now();
                if ($finalPrice !== null) {
                    $lockedOrder->final_price = $finalPrice;
                }

                $lockedAssignment->status = AssignmentStatus::Completed;
                $lockedAssignment->save();

                Vendor::query()->whereKey($vendorId)->increment('completed_orders_count');
            }

            $lockedOrder->save();

            $this->logService->record(
                order: $lockedOrder,
                action: 'status_changed',
                fromStatus: $fromStatus,
                toStatus: $targetStatus->value,
                note: $note ?: "Status pekerjaan diperbarui menjadi {$targetStatus->label()}.",
                meta: array_filter([
                    'assignment_id' => $lockedAssignment->id,
                    'final_price' => $finalPrice,
                    'has_evidence' => $evidencePath !== null,
                ], static fn ($v) => $v !== null),
                actor: $actor,
                request: $request,
            );

            return $lockedOrder;
        });
    }

    /**
     * Batalkan pesanan oleh admin dan tutup seluruh assignment aktif.
     */
    public function cancelOrder(
        Order $order,
        User $actor,
        string $reason,
        ?Request $request = null,
    ): Order {
        return DB::transaction(function () use ($order, $actor, $reason, $request): Order {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (! $lockedOrder->status->canTransitionTo(OrderStatus::Cancelled)) {
                throw new DomainException('Pesanan yang sudah selesai atau dibatalkan tidak dapat dibatalkan ulang.');
            }

            $fromStatus = $lockedOrder->status->value;

            $lockedOrder->assignments()
                ->whereIn('status', [AssignmentStatus::Offered->value, AssignmentStatus::Accepted->value])
                ->update([
                    'status' => AssignmentStatus::Cancelled->value,
                    'responded_at' => now(),
                    'reject_reason' => mb_substr($reason, 0, 255),
                ]);

            $lockedOrder->status = OrderStatus::Cancelled;
            $lockedOrder->assigned_vendor_id = null;
            $lockedOrder->cancelled_at = now();
            $lockedOrder->cancel_reason = mb_substr($reason, 0, 255);
            $lockedOrder->save();

            $this->logService->record(
                order: $lockedOrder,
                action: 'order_cancelled',
                fromStatus: $fromStatus,
                toStatus: OrderStatus::Cancelled->value,
                note: $reason,
                actor: $actor,
                request: $request,
            );

            return $lockedOrder;
        });
    }

    /**
     * Eksekusi pemilihan kandidat & pembuatan penawaran di dalam transaksi yang sudah mengunci order.
     */
    private function assignNextLocked(
        Order $order,
        int $round,
        ?User $actor = null,
        ?Vendor $manualVendor = null,
        ?string $reason = null,
        ?Request $request = null,
    ): ?OrderAssignment {
        $fromStatus = $order->status->value;
        $maxAttempts = max(1, (int) config('yajasa.routing.max_attempts_per_round', 5));
        $attemptsInRound = $order->assignments()->where('rotation_round', $round)->count();

        if ($manualVendor !== null) {
            $candidate = Vendor::query()
                ->verified()
                ->available()
                ->whereHas('user', fn ($q) => $q->where('is_active', true))
                ->lockForUpdate()
                ->find($manualVendor->id);

            if ($candidate === null) {
                throw new DomainException('Mitra yang dipilih tidak aktif atau belum terverifikasi.');
            }
        } else {
            if ($attemptsInRound >= $maxAttempts) {
                return $this->markExhausted($order, $fromStatus, 'Batas percobaan rotasi putaran tercapai.', $actor, $request);
            }

            $candidate = Vendor::query()
                ->eligibleForRotation((int) $order->category_id, (int) $order->service_area_id)
                ->whereDoesntHave('assignments', fn ($q) => $q
                    ->where('order_id', $order->id)
                    ->where('rotation_round', $round)
                    ->whereIn('status', [
                        AssignmentStatus::Offered->value,
                        AssignmentStatus::Rejected->value,
                        AssignmentStatus::TimedOut->value,
                    ]))
                ->lockForUpdate()
                ->first();

            if ($candidate === null) {
                return $this->markExhausted($order, $fromStatus, 'Tidak ada lagi mitra eligible pada putaran ini.', $actor, $request);
            }
        }

        $attemptNo = ((int) $order->assignments()->max('attempt_no')) + 1;
        $offeredAt = now();
        $timeoutMinutes = max(1, (int) config('yajasa.routing.offer_timeout_minutes', 15));
        $expiresAt = $offeredAt->copy()->addMinutes($timeoutMinutes);

        $assignment = OrderAssignment::query()->create([
            'order_id' => $order->id,
            'vendor_id' => $candidate->id,
            'assigned_by' => $actor?->id,
            'attempt_no' => $attemptNo,
            'rotation_round' => $round,
            'status' => AssignmentStatus::Offered,
            'offered_at' => $offeredAt,
            'expires_at' => $expiresAt,
        ]);

        $candidate->forceFill(['last_assigned_at' => $offeredAt])->save();

        $order->status = OrderStatus::AwaitingPartner;
        $order->assigned_vendor_id = $candidate->id;
        $order->save();

        $action = $manualVendor !== null ? 'offer_sent_manual' : 'offer_sent';

        $this->logService->record(
            order: $order,
            action: $action,
            fromStatus: $fromStatus,
            toStatus: OrderStatus::AwaitingPartner->value,
            note: $reason ?: "Penawaran dikirim ke {$candidate->business_name} (batas {$timeoutMinutes} menit).",
            meta: [
                'assignment_id' => $assignment->id,
                'vendor_id' => $candidate->id,
                'attempt_no' => $attemptNo,
                'rotation_round' => $round,
                'expires_at' => $expiresAt->toIso8601String(),
            ],
            actor: $actor,
            actorRole: $actor?->role?->value ?? 'system',
            request: $request,
        );

        return $assignment;
    }

    private function markExhausted(
        Order $order,
        string $fromStatus,
        string $note,
        ?User $actor = null,
        ?Request $request = null,
    ): null {
        $order->status = OrderStatus::RoutingExhausted;
        $order->assigned_vendor_id = null;
        $order->save();

        $this->logService->record(
            order: $order,
            action: 'routing_exhausted',
            fromStatus: $fromStatus,
            toStatus: OrderStatus::RoutingExhausted->value,
            note: $note,
            actor: $actor,
            actorRole: $actor?->role?->value ?? 'system',
            request: $request,
        );

        return null;
    }
}
