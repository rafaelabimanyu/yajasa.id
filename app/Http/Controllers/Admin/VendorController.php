<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyVendorRequest;
use App\Models\Vendor;
use App\Services\OrderRoutingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $vendors = Vendor::query()
            ->with(['user:id,email,phone,is_active', 'categories:id,name', 'serviceAreas:id,name'])
            ->when(
                $statusFilter !== '' && VerificationStatus::tryFrom($statusFilter) !== null,
                fn ($q) => $q->where('verification_status', $statusFilter)
            )
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search): void {
                $sub->where('business_name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.vendors.index', compact('vendors', 'statusFilter', 'search'));
    }

    public function show(Vendor $vendor): View
    {
        Gate::authorize('verify', $vendor);

        $vendor->load([
            'user:id,name,email,phone,is_active,last_login_at',
            'verifier:id,name',
            'categories:id,name',
            'serviceAreas:id,name,city',
        ]);

        return view('admin.vendors.show', compact('vendor'));
    }

    public function verify(
        VerifyVendorRequest $request,
        Vendor $vendor,
        OrderRoutingService $routingService,
    ): RedirectResponse {
        Gate::authorize('verify', $vendor);

        $previousStatus = $vendor->verification_status?->value;
        $newStatus = VerificationStatus::from((string) $request->validated('verification_status'));
        $note = $request->validated('verification_note');

        $vendor->verification_status = $newStatus;
        $vendor->verification_note = $note;

        $cancelledOffers = 0;

        if ($newStatus === VerificationStatus::Verified) {
            $vendor->verified_at = now();
            $vendor->verified_by = $request->user()->id;
            $vendor->is_available = true;
            $vendor->save();
        } else {
            $vendor->is_available = false;
            $vendor->save();

            $cancelledOffers = $routingService->cancelActiveOffersForVendor(
                vendor: $vendor,
                actor: $request->user(),
                reason: $note ?: "Status mitra diubah menjadi {$newStatus->label()}.",
            );
        }

        // Catatan audit verifikasi vendor (order_logs dikhususkan untuk audit level pesanan).
        Log::info('vendor_verification_changed', [
            'vendor_id' => $vendor->id,
            'vendor_slug' => $vendor->slug,
            'actor_id' => $request->user()->id,
            'from_status' => $previousStatus,
            'to_status' => $newStatus->value,
            'cancelled_offers' => $cancelledOffers,
            'note' => $note,
            'ip_address' => $request->ip(),
        ]);

        $message = "Status mitra diperbarui menjadi {$newStatus->label()}.";
        if ($cancelledOffers > 0) {
            $message .= " {$cancelledOffers} penawaran aktif dibatalkan dan dirotasi ulang.";
        }

        return redirect()
            ->route('admin.vendors.show', $vendor)
            ->with('success', $message);
    }
}
