<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Memastikan pengguna terautentikasi, aktif, dan memiliki peran yang sesuai.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            $loginRoute = $request->is('admin', 'admin/*') ? 'admin.login' : 'mitra.login';

            return redirect()->route($loginRoute);
        }

        if (! $user->is_active) {
            $loginRoute = $request->is('admin', 'admin/*') ? 'admin.login' : 'mitra.login';

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route($loginRoute)
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi admin YaJasa untuk bantuan.']);
        }

        $userRole = $user->role?->value;
        if ($userRole === null || ! in_array($userRole, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
