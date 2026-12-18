<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $storeId = session('active_store_id');
        $hasFilter = $request->filled('search') || $request->filled('category_id') || $request->filled('status');
        $loadError = null;
        $totalStoreProducts = 0;

        try {
            $categories = Category::where('store_id', $storeId)->orderBy('name')->get();
            $totalStoreProducts = Product::where('store_id', $storeId)->count();

            $query = Product::where('store_id', $storeId)->with('category');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            }

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            if ($request->filled('status')) {
                if ($request->status === 'out_of_stock') {
                    $query->where('stock', '<=', 0);
                } elseif ($request->status === 'low_stock') {
                    $query->where('stock', '>', 0)->whereRaw('stock <= minimum_stock');
                } elseif ($request->status === 'safe_stock') {
                    $query->whereRaw('stock > minimum_stock');
                }
            }

            $products = $query->latest()->paginate(10)->withQueryString();
        } catch (\Throwable $e) {
            report($e);
            $loadError = 'Gagal memuat data produk dari server. Silakan periksa koneksi atau coba muat ulang halaman.';
            $categories = collect();
            $products = new LengthAwarePaginator([], 0, 10, 1, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);
        }

        return view('products.index', compact(
            'products',
            'categories',
            'totalStoreProducts',
            'hasFilter',
            'loadError'
        ));
    }

    public function create()
    {
        $storeId = session('active_store_id');
        $categories = Category::where('store_id', $storeId)->orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $storeId = session('active_store_id');

        $validated = $request->validate([
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products')->where(fn ($q) => $q->where('store_id', $storeId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('store_id', $storeId)),
            ],
            'unit' => ['required', 'string', 'max:50'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'sku.required' => 'SKU produk wajib diisi.',
            'sku.unique' => 'SKU ini sudah digunakan pada produk lain di toko Anda.',
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid untuk toko Anda.',
            'unit.required' => 'Satuan produk wajib diisi.',
            'minimum_stock.required' => 'Batas minimum stok wajib diisi.',
            'minimum_stock.integer' => 'Batas minimum stok harus berupa angka bulat.',
            'minimum_stock.min' => 'Batas minimum stok tidak boleh negatif.',
            'purchase_price.numeric' => 'Harga beli harus berupa angka yang valid.',
            'purchase_price.min' => 'Harga beli tidak boleh negatif.',
        ]);

        try {
            Product::create([
                'store_id' => $storeId,
                'category_id' => $validated['category_id'] ?? null,
                'sku' => strtoupper($validated['sku']),
                'name' => $validated['name'],
                'unit' => $validated['unit'],
                'stock' => 0, // Stok awal selalu 0, harus lewat Transaksi Stok Masuk
                'minimum_stock' => $validated['minimum_stock'],
                'purchase_price' => $validated['purchase_price'] ?? 0,
                'description' => $validated['description'] ?? null,
            ]);

            return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan. Silakan catat stok awal melalui menu Stok Masuk.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal menyimpan produk baru. Silakan periksa data Anda dan coba kembali.');
        }
    }

    public function show($id)
    {
        $storeId = session('active_store_id');
        $product = Product::where('store_id', $storeId)->with('category')->findOrFail($id);

        $recentTransactions = $product->transactionItems()
            ->with(['transaction.user'])
            ->latest()
            ->limit(10)
            ->get();

        return view('products.show', compact('product', 'recentTransactions'));
    }

    public function edit($id)
    {
        $storeId = session('active_store_id');
        $product = Product::where('store_id', $storeId)->findOrFail($id);
        $categories = Category::where('store_id', $storeId)->orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $storeId = session('active_store_id');
        $product = Product::where('store_id', $storeId)->findOrFail($id);

        $validated = $request->validate([
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products')
                    ->where(fn ($q) => $q->where('store_id', $storeId))
                    ->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('store_id', $storeId)),
            ],
            'unit' => ['required', 'string', 'max:50'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'sku.required' => 'SKU produk wajib diisi.',
            'sku.unique' => 'SKU ini sudah digunakan pada produk lain di toko Anda.',
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid untuk toko Anda.',
            'unit.required' => 'Satuan produk wajib diisi.',
            'minimum_stock.required' => 'Batas minimum stok wajib diisi.',
            'minimum_stock.integer' => 'Batas minimum stok harus berupa angka bulat.',
            'minimum_stock.min' => 'Batas minimum stok tidak boleh negatif.',
            'purchase_price.numeric' => 'Harga beli harus berupa angka yang valid.',
            'purchase_price.min' => 'Harga beli tidak boleh negatif.',
        ]);

        try {
            // Catatan: 'stock' sengaja tidak diperbarui di sini demi integritas data dan audit riwayat stok!
            $product->update([
                'category_id' => $validated['category_id'] ?? null,
                'sku' => strtoupper($validated['sku']),
                'name' => $validated['name'],
                'unit' => $validated['unit'],
                'minimum_stock' => $validated['minimum_stock'],
                'purchase_price' => $validated['purchase_price'] ?? 0,
                'description' => $validated['description'] ?? null,
            ]);

            return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal memperbarui data produk. Silakan coba kembali.');
        }
    }

    public function destroy($id)
    {
        $storeId = session('active_store_id');
        $product = Product::where('store_id', $storeId)->findOrFail($id);

        try {
            // Menggunakan soft delete agar riwayat transaksi masa lalu tetap utuh
            $product->delete();

            return redirect()->route('products.index')->with('success', 'Produk berhasil diarsipkan/dihapus.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menghapus produk. Silakan coba kembali.');
        }
    }
}
