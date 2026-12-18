<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockTransactionItem;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin Platform StokIn
        $superAdmin = User::create([
            'name' => 'Super Admin StokIn',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123'),
            'global_role' => 'superadmin',
        ]);

        // 2. TOKO 1: Toko Agape Grocery (UMKM Retail)
        $store1 = Store::create([
            'name' => 'Agape Grocery',
            'code' => 'Agape-01',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 45, Bandung',
            'is_active' => true,
        ]);

        // Akun Pemilik Toko 1
        $owner1 = User::create([
            'name' => 'Elise Zakaria',
            'email' => 'elise@gmail.com',
            'password' => Hash::make('elise123'),
            'global_role' => 'user',
        ]);
        $store1->users()->attach($owner1->id, ['role' => 'owner', 'is_active' => true]);

        // Akun Pegawai Toko 1
        $staff1 = User::create([
            'name' => 'Anya',
            'email' => 'anya@gmail.com',
            'password' => Hash::make('anya123'),
            'global_role' => 'user',
        ]);
        $store1->users()->attach($staff1->id, ['role' => 'staff', 'is_active' => true]);

        // Kategori Toko 1
        $catSembako = Category::create(['store_id' => $store1->id, 'name' => 'Sembako Pokok', 'description' => 'Beras, minyak, gula']);
        $catMinuman = Category::create(['store_id' => $store1->id, 'name' => 'Minuman Kemasan', 'description' => 'Aneka minuman']);

        // Produk Toko 1
        // Produk A: Stok Aman
        $p1 = Product::create([
            'store_id' => $store1->id,
            'category_id' => $catSembako->id,
            'sku' => 'BRS-001',
            'name' => 'Beras Pandan Wangi 5kg',
            'unit' => 'karung',
            'stock' => 50,
            'minimum_stock' => 10,
            'purchase_price' => 70000,
            'description' => 'Beras premium wangi asli Cianjur',
        ]);

        // Produk B: Stok Menipis
        $p2 = Product::create([
            'store_id' => $store1->id,
            'category_id' => $catSembako->id,
            'sku' => 'MNY-002',
            'name' => 'Minyak Goreng 2 Liter',
            'unit' => 'pouch',
            'stock' => 4,
            'minimum_stock' => 10,
            'purchase_price' => 32000,
            'description' => 'Minyak kelapa sawit higienis',
        ]);

        // Produk C: Stok Habis
        $p3 = Product::create([
            'store_id' => $store1->id,
            'category_id' => $catMinuman->id,
            'sku' => 'MNM-003',
            'name' => 'Kopi Kapal Api Special Mix',
            'unit' => 'renceng',
            'stock' => 0,
            'minimum_stock' => 5,
            'purchase_price' => 12500,
            'description' => 'Kopi sachet 10 bungkus per renceng',
        ]);

        // Riwayat Transaksi Toko 1: Stok Masuk Beras
        $trx1 = StockTransaction::create([
            'store_id' => $store1->id,
            'user_id' => $owner1->id,
            'transaction_number' => 'IN-S1-20261101-0001',
            'type' => 'in',
            'transaction_date' => now()->subDays(3)->toDateString(),
            'reference_number' => 'PO-BERKAH-01',
            'supplier_or_recipient' => 'CV Lumbung Tani',
            'reason' => 'Pembelian Stok Awal',
            'notes' => 'Penerimaan stok awal beras 60 karung',
        ]);
        StockTransactionItem::create([
            'stock_transaction_id' => $trx1->id,
            'product_id' => $p1->id,
            'quantity' => 60,
            'stock_before' => 0,
            'stock_after' => 60,
            'unit_price' => 70000,
        ]);

        // Riwayat Transaksi Toko 1: Stok Keluar Beras
        $trx2 = StockTransaction::create([
            'store_id' => $store1->id,
            'user_id' => $staff1->id,
            'transaction_number' => 'OUT-S1-20261102-0002',
            'type' => 'out',
            'transaction_date' => now()->subDays(1)->toDateString(),
            'supplier_or_recipient' => 'Pak Joko Warung',
            'reason' => 'Penjualan Pelanggan',
            'notes' => 'Penjualan grosir beras 10 karung',
        ]);
        StockTransactionItem::create([
            'stock_transaction_id' => $trx2->id,
            'product_id' => $p1->id,
            'quantity' => 10,
            'stock_before' => 60,
            'stock_after' => 50,
            'unit_price' => 70000,
        ]);

        // 3. TOKO 2: Grace Market (UMKM Makanan / Jajanan)
        $store2 = Store::create([
            'name' => 'Grace Market',
            'code' => 'Grace-02',
            'phone' => '089876543210',
            'address' => 'Jl. Anggrek No. 12, Yogyakarta',
            'is_active' => true,
        ]);

        // Pemilik Toko 2
        $owner2 = User::create([
            'name' => 'Ariana Grande',
            'email' => 'ariana@gmail.com',
            'password' => Hash::make('ariana123'),
            'global_role' => 'user',
        ]);
        $store2->users()->attach($owner2->id, ['role' => 'owner', 'is_active' => true]);

        // Kategori & Produk Toko 2 (Makanan Ringan & Frozen Food)
        $catSnack = Category::create(['store_id' => $store2->id, 'name' => 'Keripik & Snack', 'description' => 'Camilan dan makanan ringan gurih']);
        $catFrozen = Category::create(['store_id' => $store2->id, 'name' => 'Frozen Food & Lauk', 'description' => 'Makanan beku siap masak']);
        
        // Produk Toko 2 untuk membuktikan tenant isolation
        $pStore2_1 = Product::create([
            'store_id' => $store2->id,
            'category_id' => $catSnack->id,
            'sku' => 'SNK-001',
            'name' => 'Keripik Singkong Balado 200g',
            'unit' => 'bungkus',
            'stock' => 45,
            'minimum_stock' => 10,
            'purchase_price' => 12000,
            'description' => 'Keripik renyah rasa pedas manis asli',
        ]);

        $pStore2_2 = Product::create([
            'store_id' => $store2->id,
            'category_id' => $catFrozen->id,
            'sku' => 'FRZ-002',
            'name' => 'Nugget Ayam Crispy 500g',
            'unit' => 'pack',
            'stock' => 20,
            'minimum_stock' => 5,
            'purchase_price' => 38000,
            'description' => 'Daging ayam olahan bergizi',
        ]);
    }
}
