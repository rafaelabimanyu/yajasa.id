<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CancelOrderRequest;
use App\Models\Order;
use App\Models\Vendor;
use App\Services\OrderRoutingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->with(['category:id,name', 'serviceArea:id,name', 'assignedVendor:id,business_name'])
            ->when(
                $statusFilter !== '' && OrderStatus::tryFrom($statusFilter) !== null,
                fn ($q) => $q->where('status', $statusFilter)
            )
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search): void {
                $sub->where('ticket_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'statusFilter', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load([
            'category:id,name',
            'serviceArea:id,name,city',
            'assignedVendor:id,business_name,owner_name',
            'assignments.vendor:id,business_name,owner_name',
            'assignments.assigner:id,name',
            'logs.actor:id,name',
            'review',
        ]);

        $verifiedVendors = Vendor::query()
            ->verified()
            ->available()
            ->orderBy('business_name')
            ->get(['id', 'business_name', 'owner_name']);

        return view('admin.orders.show', compact('order', 'verifiedVendors'));
    }

    public function cancel(
        CancelOrderRequest $request,
        Order $order,
        OrderRoutingService $routingService,
    ): RedirectResponse {
        try {
            $routingService->cancelOrder(
                order: $order,
                actor: $request->user(),
                reason: (string) $request->validated('reason'),
                request: $request,
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pesanan {$order->ticket_code} telah dibatalkan.");
    }

    public function evidence(Order $order): StreamedResponse
    {
        abort_if($order->evidence_path === null || ! Storage::disk('local')->exists($order->evidence_path), 404);

        return Storage::disk('local')->response($order->evidence_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
