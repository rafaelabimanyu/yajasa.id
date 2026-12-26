<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderLog;
use App\Models\ServiceArea;
use App\Services\EvidenceUploadService;
use App\Services\OrderCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function create(Request $request): View
    {
        $categories = Category::query()->active()->get(['id', 'name', 'slug', 'estimate_note']);
        $areas = ServiceArea::query()->active()->get(['id', 'name', 'city', 'slug']);

        $selectedCategorySlug = (string) $request->query('category', '');
        $selectedAreaSlug = (string) $request->query('area', '');
        $preferredVendorSlug = (string) $request->query('vendor_ref', '');

        $selectedCategoryId = $categories->firstWhere('slug', $selectedCategorySlug)?->id;
        $selectedAreaId = $areas->firstWhere('slug', $selectedAreaSlug)?->id;

        return view('public.orders.create', compact(
            'categories',
            'areas',
            'selectedCategoryId',
            'selectedAreaId',
            'preferredVendorSlug',
        ));
    }

    public function store(
        StoreOrderRequest $request,
        OrderCodeService $codeService,
        EvidenceUploadService $uploadService,
    ): RedirectResponse {
        $evidencePath = null;

        try {
            if ($request->hasFile('evidence')) {
                $evidencePath = $uploadService->store($request->file('evidence'));
            }

            $order = DB::transaction(function () use ($request, $codeService, $evidencePath): Order {
                $phone = (string) $request->validated('customer_phone');
                $ticketCode = $codeService->generate();

                $order = Order::query()->create([
                    'ticket_code' => $ticketCode,
                    'category_id' => $request->validated('category_id'),
                    'service_area_id' => $request->validated('service_area_id'),
                    'preferred_vendor_slug' => $request->validated('preferred_vendor_slug'),
                    'customer_name' => $request->validated('customer_name'),
                    'customer_phone' => $phone,
                    'customer_phone_last4' => substr($phone, -4),
                    'customer_email' => $request->validated('customer_email'),
                    'address_detail' => $request->validated('address_detail'),
                    'address_landmark' => $request->validated('address_landmark'),
                    'problem_summary' => $request->validated('problem_summary'),
                    'preferred_schedule' => $request->validated('preferred_schedule'),
                    'evidence_path' => $evidencePath,
                    'status' => OrderStatus::New,
                ]);

                OrderLog::query()->create([
                    'order_id' => $order->id,
                    'actor_id' => auth()->id(),
                    'actor_role' => 'customer',
                    'action' => 'order_created',
                    'from_status' => null,
                    'to_status' => OrderStatus::New->value,
                    'note' => 'Tiket pesanan baru dibuat melalui formulir publik.',
                    'ip_address' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
                ]);

                return $order;
            });
        } catch (Throwable $exception) {
            $uploadService->delete($evidencePath);
            throw $exception;
        }

        return redirect()
            ->route('tracking.index', ['ticket' => $order->ticket_code])
            ->with('order_created', [
                'ticket_code' => $order->ticket_code,
                'category' => $order->category?->name ?? '',
                'area' => $order->serviceArea?->name ?? '',
            ]);
    }
}
