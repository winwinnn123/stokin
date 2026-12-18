<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalStores = Store::count();
        $activeStores = Store::where('is_active', true)->count();
        $totalUsers = User::where('global_role', '!=', 'superadmin')->count();
        $totalProducts = Product::count();
        $totalTransactions = StockTransaction::count();

        $query = Store::withCount(['users', 'products', 'stockTransactions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $stores = $query->latest()->paginate(10)->withQueryString();

        return view('superadmin.dashboard', compact(
            'totalStores',
            'activeStores',
            'totalUsers',
            'totalProducts',
            'totalTransactions',
            'stores'
        ));
    }

    public function showStore($id)
    {
        $store = Store::withCount(['users', 'categories', 'products', 'stockTransactions'])
            ->with(['users' => function ($q) {
                $q->orderByPivot('role');
            }])
            ->findOrFail($id);

        return view('superadmin.store-detail', compact('store'));
    }

    public function toggleStoreStatus($id)
    {
        $store = Store::findOrFail($id);
        $store->is_active = !$store->is_active;
        $store->save();

        $statusText = $store->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Toko {$store->name} berhasil {$statusText}.");
    }

    public function impersonateStore($id)
    {
        // Super Admin tidak masuk ke dashboard operasional pemilik toko;
        // arahkan ke halaman detail toko di Panel Super Admin.
        return redirect()->route('superadmin.stores.show', $id);
    }
}
