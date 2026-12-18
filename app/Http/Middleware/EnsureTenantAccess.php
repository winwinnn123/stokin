<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Super Admin tidak menggunakan dashboard atau rute operasional pemilik/pegawai toko
        if ($user->isSuperAdmin()) {
            abort(403, 'Akses ditolak: Super Admin tidak menggunakan dashboard operasional pemilik toko. Gunakan Panel Super Admin.');
        }

        // Pengguna toko (Owner / Staff)
        $activeStoreId = $request->session()->get('active_store_id');
        $store = null;

        if ($activeStoreId) {
            $store = $user->stores()
                ->where('stores.id', $activeStoreId)
                ->wherePivot('is_active', true)
                ->where('stores.is_active', true)
                ->first();
        }

        if (!$store) {
            $store = $user->stores()
                ->wherePivot('is_active', true)
                ->where('stores.is_active', true)
                ->first();

            if ($store) {
                $request->session()->put('active_store_id', $store->id);
            }
        }

        if (!$store) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun atau toko Anda sedang dinonaktifkan atau belum memiliki akses toko aktif. Silakan hubungi admin.',
            ]);
        }

        $userRole = $user->roleInStore($store->id);

        view()->share('currentStore', $store);
        view()->share('currentUserRole', $userRole);

        return $next($request);
    }
}
