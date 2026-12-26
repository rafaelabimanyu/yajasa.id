<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mitra;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePartnerProfileRequest;
use App\Models\Category;
use App\Models\ServiceArea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $vendor = $user?->vendor()->with(['categories:id', 'serviceAreas:id'])->firstOrFail();

        Gate::authorize('update', $vendor);

        $categories = Category::query()->active()->get(['id', 'name']);
        $areas = ServiceArea::query()->active()->get(['id', 'name', 'city']);

        return view('mitra.profile', compact('user', 'vendor', 'categories', 'areas'));
    }

    public function update(UpdatePartnerProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $vendor = $user->vendor()->firstOrFail();

        Gate::authorize('update', $vendor);

        DB::transaction(function () use ($request, $user, $vendor): void {
            $user->forceFill([
                'phone' => (string) $request->validated('phone'),
                'name' => (string) $request->validated('owner_name'),
            ])->save();

            // Hanya izinkan perubahan kolom profil aman; status verifikasi & rating tetap terkunci.
            $vendor->owner_name = (string) $request->validated('owner_name');
            $vendor->business_name = (string) $request->validated('business_name');
            $vendor->team_size = (int) $request->validated('team_size');
            $vendor->base_address = (string) $request->validated('base_address');
            $vendor->service_hours = $request->validated('service_hours');
            $vendor->bio = $request->validated('bio');

            if ($vendor->verification_status === VerificationStatus::Verified) {
                $vendor->is_available = $request->boolean('is_available');
            } else {
                $vendor->is_available = false;
            }

            $vendor->save();
            $vendor->categories()->sync($request->validated('categories'));
            $vendor->serviceAreas()->sync($request->validated('service_areas'));
        });

        return redirect()
            ->route('mitra.profile')
            ->with('success', 'Profil usaha Anda berhasil diperbarui.');
    }
}
