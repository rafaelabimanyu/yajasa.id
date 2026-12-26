<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\LookupTicketRequest;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Order;
use App\Models\Review;
use App\Services\ContactMaskingService;
use App\Services\OrderLogService;
use App\Services\VendorRatingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $prefilledTicket = strtoupper(trim((string) $request->query('ticket', '')));

        return view('public.tracking.index', [
            'prefilledTicket' => $prefilledTicket,
            'order' => null,
            'verifiedLast4' => null,
        ]);
    }

    public function lookup(LookupTicketRequest $request): View
    {
        $ticketCode = (string) $request->validated('ticket_code');
        $last4 = (string) $request->validated('phone_last4');

        $order = Order::query()
            ->where('ticket_code', $ticketCode)
            ->with([
                'category:id,name,slug',
                'serviceArea:id,name,city',
                'assignedVendor:id,business_name,owner_name,slug,team_size,rating_avg,rating_count',
                'review',
                'logs' => fn ($q) => $q->select(['id', 'order_id', 'action', 'to_status', 'created_at'])->orderBy('created_at'),
            ])
            ->first();

        if ($order === null || ! hash_equals((string) $order->customer_phone_last4, $last4)) {
            return view('public.tracking.index', [
                'prefilledTicket' => $ticketCode,
                'order' => null,
                'verifiedLast4' => null,
                'lookupError' => 'Kode tiket atau 4 digit terakhir nomor WhatsApp tidak cocok. Periksa kembali data Anda.',
            ]);
        }

        return view('public.tracking.index', [
            'prefilledTicket' => $ticketCode,
            'order' => $order,
            'verifiedLast4' => $last4,
        ]);
    }

    public function storeReview(
        StoreReviewRequest $request,
        string $ticket_code,
        VendorRatingService $ratingService,
        ContactMaskingService $maskingService,
        OrderLogService $logService,
    ): RedirectResponse {
        $ticketCode = strtoupper(trim($ticket_code));
        $last4 = (string) $request->validated('phone_last4');

        $order = Order::query()
            ->where('ticket_code', $ticketCode)
            ->with(['assignedVendor', 'review'])
            ->first();

        if ($order === null || ! hash_equals((string) $order->customer_phone_last4, $last4)) {
            return back()->withErrors(['phone_last4' => 'Verifikasi kode tiket dan 4 digit terakhir WhatsApp gagal.']);
        }

        if ($order->status !== OrderStatus::Completed || $order->assignedVendor === null) {
            return back()->withErrors(['rating' => 'Ulasan hanya dapat dikirim setelah pekerjaan selesai.']);
        }

        if ($order->review !== null) {
            return back()->withErrors(['rating' => 'Ulasan untuk tiket ini sudah pernah dikirim.']);
        }

        DB::transaction(function () use ($request, $order, $ratingService, $maskingService, $logService): void {
            Review::query()->create([
                'order_id' => $order->id,
                'vendor_id' => $order->assignedVendor->id,
                'reviewer_name' => $maskingService->maskName($order->customer_name),
                'rating' => (int) $request->validated('rating'),
                'comment' => $request->validated('comment'),
                'is_published' => true,
            ]);

            $ratingService->recalculate($order->assignedVendor);

            $logService->record(
                order: $order,
                action: 'review_submitted',
                fromStatus: $order->status->value,
                toStatus: $order->status->value,
                note: 'Ulasan pelanggan terverifikasi disimpan.',
                meta: ['rating' => (int) $request->validated('rating')],
                actorRole: 'customer',
                request: $request,
            );
        });

        return redirect()
            ->route('tracking.index', ['ticket' => $order->ticket_code])
            ->with('success', 'Terima kasih! Ulasan Anda sudah tersimpan dan rating mitra telah diperbarui.');
    }
}
