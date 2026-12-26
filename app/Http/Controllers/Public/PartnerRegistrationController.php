<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterPartnerRequest;
use App\Models\Category;
use App\Models\ServiceArea;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PartnerRegistrationController extends Controller
{
    public function create(): View
    {
        $categories = Category::query()->active()->get(['id', 'name', 'slug']);
        $areas = ServiceArea::query()->active()->get(['id', 'name', 'city', 'slug']);

        return view('public.partner.register', compact('categories', 'areas'));
    }

    public function store(RegisterPartnerRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request): User {
            $user = new User([
                'name' => (string) $request->validated('name'),
                'email' => (string) $request->validated('email'),
                'phone' => (string) $request->validated('phone'),
                'password' => (string) $request->validated('password'),
                'is_active' => true,
            ]);
            $user->role = UserRole::Mitra;
            $user->save();

            $businessName = (string) $request->validated('business_name');
            $baseSlug = Str::slug($businessName) ?: 'mitra-yajasa';
            $slug = $baseSlug;
            $suffix = 1;
            while (Vendor::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix++;
            }

            $vendor = new Vendor([
                'user_id' => $user->id,
                'owner_name' => (string) $request->validated('owner_name'),
                'business_name' => $businessName,
                'slug' => $slug,
                'team_size' => (int) $request->validated('team_size'),
                'base_address' => (string) $request->validated('base_address'),
                'service_hours' => $request->validated('service_hours'),
                'bio' => $request->validated('bio'),
                'is_available' => false,
                'is_demo' => false,
            ]);
            $vendor->verification_status = VerificationStatus::Pending;
            $vendor->save();

            $vendor->categories()->sync($request->validated('categories'));
            $vendor->serviceAreas()->sync($request->validated('service_areas'));

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('mitra.dashboard')
            ->with('success', 'Pendaftaran mitra berhasil dikirim. Akun Anda saat ini menunggu verifikasi admin YaJasa.');
    }
}
