<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockTransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $storeId = session('active_store_id');
        $user = auth()->user();

        // 1. Kartu Statistik Utama
        $totalProducts = Product::where('store_id', $storeId)->count();
        $totalStockQty = (int) Product::where('store_id', $storeId)->sum('stock');
        
        $lowStockCount = Product::where('store_id', $storeId)
            ->where('stock', '>', 0)
            ->whereRaw('stock <= minimum_stock')
            ->count();

        $outOfStockCount = Product::where('store_id', $storeId)
            ->where('stock', '<=', 0)
            ->count();

        $totalStockIn = StockTransactionItem::whereHas('transaction', function ($q) use ($storeId) {
            $q->where('store_id', $storeId)->where('type', 'in');
        })->sum('quantity');

        $totalStockOut = StockTransactionItem::whereHas('transaction', function ($q) use ($storeId) {
            $q->where('store_id', $storeId)->where('type', 'out');
        })->sum('quantity');

        // 2. Transaksi Terbaru
        $recentTransactions = StockTransaction::where('store_id', $storeId)
            ->with(['user', 'items.product'])
            ->latest('transaction_date')
            ->latest('id')
            ->limit(5)
            ->get();

        // 3. Produk yang Perlu Diisi Ulang (Habis atau Menipis)
        $restockAlerts = Product::where('store_id', $storeId)
            ->whereRaw('stock <= minimum_stock')
            ->with('category')
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // 4. Data Grafik 7 Hari Terakhir (Barang Masuk vs Barang Keluar)
        $chartLabels = [];
        $chartStockIn = [];
        $chartStockOut = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $formattedDate = $date->format('d M');
            $chartLabels[] = $formattedDate;

            // Qty Masuk
            $inQty = (int) StockTransactionItem::whereHas('transaction', function ($q) use ($storeId, $date) {
                $q->where('store_id', $storeId)
                    ->where('type', 'in')
                    ->whereDate('transaction_date', $date->toDateString());
            })->sum('quantity');
            $chartStockIn[] = $inQty;

            // Qty Keluar
            $outQty = (int) StockTransactionItem::whereHas('transaction', function ($q) use ($storeId, $date) {
                $q->where('store_id', $storeId)
                    ->where('type', 'out')
                    ->whereDate('transaction_date', $date->toDateString());
            })->sum('quantity');
            $chartStockOut[] = $outQty;
        }

        return view('dashboard.index', compact(
            'totalProducts',
            'totalStockQty',
            'lowStockCount',
            'outOfStockCount',
            'totalStockIn',
            'totalStockOut',
            'recentTransactions',
            'restockAlerts',
            'chartLabels',
            'chartStockIn',
            'chartStockOut'
        ));
    }
}

