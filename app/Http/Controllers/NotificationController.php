<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $storeId = session('active_store_id');

        $outOfStockProducts = Product::where('store_id', $storeId)
            ->where('stock', '<=', 0)
            ->with('category')
            ->orderBy('name')
            ->get();

        $lowStockProducts = Product::where('store_id', $storeId)
            ->where('stock', '>', 0)
            ->whereRaw('stock <= minimum_stock')
            ->with('category')
            ->orderBy('stock')
            ->get();

        return view('notifications.index', compact('outOfStockProducts', 'lowStockProducts'));
    }
}

