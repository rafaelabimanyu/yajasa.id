<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mitra;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejectAssignmentRequest;
use App\Http\Requests\UpdateAssignmentStatusRequest;
use App\Models\OrderAssignment;
use App\Services\ContactMaskingService;
use App\Services\EvidenceUploadService;
use App\Services\OrderLogService;
use App\Services\OrderRoutingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AssignmentController extends Controller
{
    public function show(
        Request $request,
        OrderAssignment $assignment,
        ContactMaskingService $maskingService,
        OrderLogService $logService,
    ): View {
        Gate::authorize('view', $assignment);

        $assignment->load([
            'order.category:id,name',
            'order.serviceArea:id,name,city',
        ]);

        $order = $assignment->order;
        $customerView = $maskingService->customerViewForAssignment($order, $assignment);

        if ($customerView['is_unmasked']) {
            $cacheKey = 'contact_viewed_'.$request->user()->id.'_'.$order->id;
            if (! $request->session()->has($cacheKey)) {
                $logService->record(
                    order: $order,
                    action: 'contact_viewed',
                    fromStatus: $order->status->value,
                    toStatus: $order->status->value,
                    note: 'Mitra membuka halaman detail dengan kontak terbuka.',
                    meta: ['assignment_id' => $assignment->id],
                    actor: $request->user(),
                    request: $request,
                );
                $request->session()->put($cacheKey, now()->timestamp);
            }
        }

        $canRespond = $request->user()->can('respond', $assignment);
        $canUpdateWork = $request->user()->can('updateWork', $assignment);
        $canViewEvidence = $order->evidence_path !== null && $request->user()->can('viewEvidence', $assignment);

        return view('mitra.assignments.show', compact(
            'assignment',
            'order',
            'customerView',
            'canRespond',
            'canUpdateWork',
            'canViewEvidence',
        ));
    }

    public function accept(
        Request $request,
        OrderAssignment $assignment,
        OrderRoutingService $routingService,
    ): RedirectResponse {
        Gate::authorize('view', $assignment);

        try {
            $routingService->acceptOffer($assignment, $request->user(), $request);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('mitra.assignments.show', $assignment)
            ->with('success', 'Penugasan diterima. Kontak pelanggan sekarang terbuka khusus untuk Anda.');
    }

    public function reject(
        RejectAssignmentRequest $request,
        OrderAssignment $assignment,
        OrderRoutingService $routingService,
    ): RedirectResponse {
        Gate::authorize('view', $assignment);

        try {
            $routingService->rejectOffer(
                assignment: $assignment,
                actor: $request->user(),
                reason: (string) $request->validated('reject_reason'),
                request: $request,
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('mitra.dashboard')
            ->with('success', 'Penawaran ditolak dan tiket telah dikembalikan ke sistem rotasi.');
    }

    public function updateStatus(
        UpdateAssignmentStatusRequest $request,
        OrderAssignment $assignment,
        OrderRoutingService $routingService,
        EvidenceUploadService $uploadService,
    ): RedirectResponse {
        Gate::authorize('updateWork', $assignment);

        $evidencePath = null;

        try {
            if ($request->hasFile('evidence')) {
                $evidencePath = $uploadService->store($request->file('evidence'));
            }

            $routingService->updateWorkStatus(
                assignment: $assignment,
                actor: $request->user(),
                targetStatus: OrderStatus::from((string) $request->validated('status')),
                finalPrice: $request->filled('final_price') ? (int) $request->validated('final_price') : null,
                evidencePath: $evidencePath,
                note: $request->validated('note'),
                request: $request,
            );
        } catch (DomainException $e) {
            $uploadService->delete($evidencePath);

            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            $uploadService->delete($evidencePath);
            throw $e;
        }

        return redirect()
            ->route('mitra.assignments.show', $assignment)
            ->with('success', 'Status pekerjaan berhasil diperbarui.');
    }

    public function evidence(OrderAssignment $assignment): StreamedResponse
    {
        Gate::authorize('viewEvidence', $assignment);

        $path = $assignment->order?->evidence_path;
        abort_if($path === null || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
