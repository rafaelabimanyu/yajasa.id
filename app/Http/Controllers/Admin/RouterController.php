<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignOrderRequest;
use App\Http\Requests\ResetRoundRequest;
use App\Models\Order;
use App\Models\Vendor;
use App\Services\OrderRoutingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RouterController extends Controller
{
    public function index(): View
    {
        $queueOrders = Order::query()
            ->whereIn('status', [
                OrderStatus::RoutingExhausted->value,
                OrderStatus::New->value,
                OrderStatus::AwaitingPartner->value,
            ])
            ->with([
                'category:id,name',
                'serviceArea:id,name,city',
                'assignedVendor:id,business_name,owner_name',
                'activeAssignment',
            ])
            ->orderByRaw("CASE status WHEN 'routing_exhausted' THEN 0 WHEN 'new' THEN 1 ELSE 2 END ASC")
            ->orderBy('created_at')
            ->paginate(20);

        $verifiedVendors = Vendor::query()
            ->verified()
            ->available()
            ->orderBy('business_name')
            ->get(['id', 'business_name', 'owner_name', 'last_assigned_at']);

        return view('admin.router.index', compact('queueOrders', 'verifiedVendors'));
    }

    public function assign(
        AssignOrderRequest $request,
        Order $order,
        OrderRoutingService $routingService,
    ): RedirectResponse {
        $mode = (string) $request->validated('mode');
        $manualVendor = $mode === 'manual'
            ? Vendor::query()->findOrFail((int) $request->validated('vendor_id'))
            : null;
        $reason = $request->validated('reason');

        try {
            $assignment = $routingService->assignNext(
                order: $order,
                actor: $request->user(),
                manualVendor: $manualVendor,
                reason: $reason,
                request: $request,
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($assignment === null) {
            return back()->with('warning', "Tidak ada mitra eligible tersedia untuk {$order->ticket_code}. Status diubah ke Kandidat Habis.");
        }

        $vendorName = $assignment->vendor?->business_name ?? 'mitra';

        return back()->with('success', "Penawaran tunggal tiket {$order->ticket_code} berhasil dikirim ke {$vendorName}.");
    }

    public function resetRound(
        ResetRoundRequest $request,
        Order $order,
        OrderRoutingService $routingService,
    ): RedirectResponse {
        try {
            $assignment = $routingService->resetRoundAndAssign(
                order: $order,
                actor: $request->user(),
                reason: (string) $request->validated('reason'),
                request: $request,
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($assignment === null) {
            return back()->with('warning', 'Putaran direset, namun masih belum ada mitra eligible tersedia.');
        }

        return back()->with('success', "Putaran baru dimulai. Penawaran dikirim ke {$assignment->vendor?->business_name}.");
    }
}
