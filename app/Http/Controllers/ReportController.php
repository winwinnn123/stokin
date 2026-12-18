<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockTransactionItem;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $storeId = session('active_store_id');
        $categories = Category::where('store_id', $storeId)->orderBy('name')->get();
        $products = Product::where('store_id', $storeId)->orderBy('name')->get();

        $reportType = $request->get('type', 'current_stock');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());
        $categoryId = $request->get('category_id');
        $productId = $request->get('product_id');

        // Laporan Stok Terkini & Status Stok
        $currentStockQuery = Product::where('store_id', $storeId)->with('category');
        if ($categoryId) {
            $currentStockQuery->where('category_id', $categoryId);
        }
        if ($reportType === 'low_stock') {
            $currentStockQuery->where('stock', '>', 0)->whereRaw('stock <= minimum_stock');
        } elseif ($reportType === 'out_of_stock') {
            $currentStockQuery->where('stock', '<=', 0);
        }
        $stockReport = $currentStockQuery->orderBy('name')->get();

        // Laporan Transaksi Masuk / Keluar / Ringkasan Periode
        $transactionItemsQuery = StockTransactionItem::whereHas('transaction', function ($q) use ($storeId, $startDate, $endDate, $reportType) {
            $q->where('store_id', $storeId)
              ->whereDate('transaction_date', '>=', $startDate)
              ->whereDate('transaction_date', '<=', $endDate);

            if ($reportType === 'stock_in') {
                $q->where('type', 'in');
            } elseif ($reportType === 'stock_out') {
                $q->where('type', 'out');
            }
        })->with(['transaction.user', 'product.category']);

        if ($productId) {
            $transactionItemsQuery->where('product_id', $productId);
        }
        if ($categoryId) {
            $transactionItemsQuery->whereHas('product', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        $transactionReport = $transactionItemsQuery->latest('id')->get();

        // Ringkasan Periode
        $summaryInQty = StockTransactionItem::whereHas('transaction', function ($q) use ($storeId, $startDate, $endDate) {
            $q->where('store_id', $storeId)
              ->where('type', 'in')
              ->whereDate('transaction_date', '>=', $startDate)
              ->whereDate('transaction_date', '<=', $endDate);
        })->sum('quantity');

        $summaryOutQty = StockTransactionItem::whereHas('transaction', function ($q) use ($storeId, $startDate, $endDate) {
            $q->where('store_id', $storeId)
              ->where('type', 'out')
              ->whereDate('transaction_date', '>=', $startDate)
              ->whereDate('transaction_date', '<=', $endDate);
        })->sum('quantity');

        return view('reports.index', compact(
            'categories',
            'products',
            'reportType',
            'startDate',
            'endDate',
            'categoryId',
            'productId',
            'stockReport',
            'transactionReport',
            'summaryInQty',
            'summaryOutQty'
        ));
    }

    public function exportCsv(Request $request)
    {
        $storeId = session('active_store_id');
        $reportType = $request->get('type', 'current_stock');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan_' . $reportType . '_' . date('Ymd_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($storeId, $reportType, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            // Menulis UTF-8 BOM untuk kompatibilitas Excel
            fputs($file, "\xEF\xBB\xBF");

            if (in_array($reportType, ['current_stock', 'low_stock', 'out_of_stock'])) {
                fputcsv($file, ['No', 'SKU', 'Nama Produk', 'Kategori', 'Satuan', 'Stok Saat Ini', 'Batas Minimum', 'Harga Beli (Rp)', 'Nilai Persediaan (Rp)', 'Status']);

                $query = Product::where('store_id', $storeId)->with('category');
                if ($reportType === 'low_stock') {
                    $query->where('stock', '>', 0)->whereRaw('stock <= minimum_stock');
                } elseif ($reportType === 'out_of_stock') {
                    $query->where('stock', '<=', 0);
                }
                $products = $query->orderBy('name')->get();

                $no = 1;
                foreach ($products as $p) {
                    $val = $p->stock * $p->purchase_price;
                    fputcsv($file, [
                        $no++,
                        $p->sku,
                        $p->name,
                        $p->category ? $p->category->name : '-',
                        $p->unit,
                        $p->stock,
                        $p->minimum_stock,
                        $p->purchase_price,
                        $val,
                        $p->stock_status_badge['label'],
                    ]);
                }
            } else {
                fputcsv($file, ['No', 'No Transaksi', 'Tanggal', 'Tipe', 'SKU', 'Nama Produk', 'Jumlah', 'Stok Sebelum', 'Stok Sesudah', 'Harga Satuan (Rp)', 'Petugas', 'Alasan/Pemasok/Catatan']);

                $items = StockTransactionItem::whereHas('transaction', function ($q) use ($storeId, $startDate, $endDate, $reportType) {
                    $q->where('store_id', $storeId)
                      ->whereDate('transaction_date', '>=', $startDate)
                      ->whereDate('transaction_date', '<=', $endDate);

                    if ($reportType === 'stock_in') {
                        $q->where('type', 'in');
                    } elseif ($reportType === 'stock_out') {
                        $q->where('type', 'out');
                    }
                })->with(['transaction.user', 'product'])->get();

                $no = 1;
                foreach ($items as $item) {
                    $trx = $item->transaction;
                    $prod = $item->product;
                    fputcsv($file, [
                        $no++,
                        $trx->transaction_number,
                        $trx->transaction_date->format('Y-m-d'),
                        $trx->type === 'in' ? 'Stok Masuk' : 'Stok Keluar',
                        $prod ? $prod->sku : '-',
                        $prod ? $prod->name : '[Dihapus]',
                        $item->quantity,
                        $item->stock_before,
                        $item->stock_after,
                        $item->unit_price,
                        $trx->user ? $trx->user->name : '-',
                        $trx->reason ?: ($trx->supplier_or_recipient ?: $trx->notes),
                    ]);
                }
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}

