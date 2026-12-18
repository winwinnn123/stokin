<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockTransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransactionController extends Controller
{
    // 1. Tampilkan Formulir Stok Masuk
    public function createStockIn()
    {
        $storeId = session('active_store_id');
        $products = Product::where('store_id', $storeId)->orderBy('name')->get();
        return view('transactions.stock_in', compact('products'));
    }

    // 2. Simpan Transaksi Stok Masuk
    public function storeStockIn(Request $request)
    {
        $storeId = session('active_store_id');

        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'product_id.required' => 'Produk wajib dipilih.',
            'quantity.required' => 'Jumlah barang masuk wajib diisi.',
            'quantity.min' => 'Jumlah barang masuk minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($validated, $storeId, $request) {
                // Kunci produk untuk update pencegahan race condition
                $product = Product::where('store_id', $storeId)
                    ->where('id', $validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $stockBefore = $product->stock;
                $stockAfter = $stockBefore + (int) $validated['quantity'];

                // 1. Catat Transaksi Header
                $trxNumber = StockTransaction::generateTransactionNumber('in', $storeId);
                $transaction = StockTransaction::create([
                    'store_id' => $storeId,
                    'user_id' => auth()->id(),
                    'transaction_number' => $trxNumber,
                    'type' => 'in',
                    'transaction_date' => $validated['transaction_date'],
                    'reference_number' => $validated['reference_number'] ?? null,
                    'supplier_or_recipient' => $validated['supplier'] ?? null,
                    'reason' => 'Pembelian / Stok Masuk',
                    'notes' => $validated['notes'] ?? null,
                ]);

                // 2. Catat Transaksi Item
                StockTransactionItem::create([
                    'stock_transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => (int) $validated['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_price' => $validated['unit_price'] ?? $product->purchase_price,
                    'notes' => $validated['notes'] ?? null,
                ]);

                // 3. Update stok produk
                $product->stock = $stockAfter;
                if (!empty($validated['unit_price'])) {
                    $product->purchase_price = $validated['unit_price'];
                }
                $product->save();
            });

            return redirect()->route('transactions.history')->with('success', 'Transaksi Stok Masuk berhasil dicatat. Stok bertambah.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal mencatat transaksi: ' . $e->getMessage());
        }
    }

    // 3. Tampilkan Formulir Stok Keluar
    public function createStockOut()
    {
        $storeId = session('active_store_id');
        $products = Product::where('store_id', $storeId)->orderBy('name')->get();
        return view('transactions.stock_out', compact('products'));
    }

    // 4. Simpan Transaksi Stok Keluar
    public function storeStockOut(Request $request)
    {
        $storeId = session('active_store_id');

        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:100'],
            'recipient' => ['nullable', 'string', 'max:255'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'product_id.required' => 'Produk wajib dipilih.',
            'quantity.required' => 'Jumlah barang keluar wajib diisi.',
            'quantity.min' => 'Jumlah barang keluar minimal 1.',
            'reason.required' => 'Alasan barang keluar wajib dipilih atau diisi.',
        ]);

        try {
            DB::transaction(function () use ($validated, $storeId, $request) {
                // Kunci produk untuk update pencegahan race condition
                $product = Product::where('store_id', $storeId)
                    ->where('id', $validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $requestedQty = (int) $validated['quantity'];

                // VALIDASI KRUSIAL: Stok tidak boleh negatif dan kuantitas keluar tidak boleh melebihi stok tersedia
                if ($requestedQty > $product->stock) {
                    throw new \Exception("Stok tidak mencukupi! Stok saat ini untuk produk '{$product->name}' adalah {$product->stock} {$product->unit}, namun Anda meminta keluar sejumlah {$requestedQty} {$product->unit}.");
                }

                $stockBefore = $product->stock;
                $stockAfter = $stockBefore - $requestedQty;

                // 1. Catat Transaksi Header
                $trxNumber = StockTransaction::generateTransactionNumber('out', $storeId);
                $transaction = StockTransaction::create([
                    'store_id' => $storeId,
                    'user_id' => auth()->id(),
                    'transaction_number' => $trxNumber,
                    'type' => 'out',
                    'transaction_date' => $validated['transaction_date'],
                    'reference_number' => $validated['reference_number'] ?? null,
                    'supplier_or_recipient' => $validated['recipient'] ?? null,
                    'reason' => $validated['reason'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                // 2. Catat Transaksi Item
                StockTransactionItem::create([
                    'stock_transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $requestedQty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_price' => $product->purchase_price,
                    'notes' => $validated['notes'] ?? null,
                ]);

                // 3. Update stok produk
                $product->stock = $stockAfter;
                $product->save();
            });

            return redirect()->route('transactions.history')->with('success', 'Transaksi Stok Keluar berhasil dicatat. Stok berkurang.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // 5. Riwayat Transaksi Lengkap
    public function history(Request $request)
    {
        $storeId = session('active_store_id');
        $products = Product::where('store_id', $storeId)->orderBy('name')->get();

        $query = StockTransaction::where('store_id', $storeId)
            ->with(['user', 'items.product']);

        // Search nomor transaksi / referensi / notes / recipient
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhere('supplier_or_recipient', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Filter Type (in / out)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter Product
        if ($request->filled('product_id')) {
            $productId = $request->product_id;
            $query->whereHas('items', function ($q) use ($productId) {
                $q->where('product_id', $productId);
            });
        }

        // Filter Date Range
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->latest('transaction_date')->latest('id')->paginate(15)->withQueryString();

        return view('transactions.history', compact('transactions', 'products'));
    }

    // 6. Detail Transaksi
    public function show($id)
    {
        $storeId = session('active_store_id');
        $transaction = StockTransaction::where('store_id', $storeId)
            ->with(['user', 'items.product'])
            ->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }
}

