<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Super Admin hanya diizinkan pada rute yang secara eksplisit menerima role 'superadmin'
        if ($user->isSuperAdmin()) {
            if (in_array('superadmin', $roles, true)) {
                return $next($request);
            }

            abort(403, 'Akses ditolak: Super Admin tidak menggunakan fitur operasional toko secara langsung.');
        }

        // Jika rute hanya khusus superadmin
        if (in_array('superadmin', $roles, true) && count($roles) === 1) {
            abort(403, 'Akses ditolak: Hanya Super Admin yang diizinkan mengakses halaman ini.');
        }

        $activeStoreId = session('active_store_id');
        if (!$activeStoreId) {
            abort(403, 'Akses ditolak: Tidak ada toko aktif.');
        }

        $role = $user->roleInStore($activeStoreId);

        if (!in_array($role, $roles, true)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk mengakses fitur ini.');
        }

        return $next($request);
    }
}
