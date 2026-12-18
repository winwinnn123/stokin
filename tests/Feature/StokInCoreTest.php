<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StokInCoreTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $owner1;
    protected User $staff1;
    protected Store $store1;
    protected User $owner2;
    protected Store $store2;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Super Admin
        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@stokin.id',
            'password' => Hash::make('password123'),
            'global_role' => 'superadmin',
        ]);

        // 2. Toko 1
        $this->store1 = Store::create([
            'name' => 'Toko 1 Sembako',
            'code' => 'STORE-01',
            'is_active' => true,
        ]);

        $this->owner1 = User::create([
            'name' => 'Owner Toko 1',
            'email' => 'owner1@test.com',
            'password' => Hash::make('password123'),
            'global_role' => 'user',
        ]);
        $this->store1->users()->attach($this->owner1->id, ['role' => 'owner', 'is_active' => true]);

        $this->staff1 = User::create([
            'name' => 'Staff Toko 1',
            'email' => 'staff1@test.com',
            'password' => Hash::make('password123'),
            'global_role' => 'user',
        ]);
        $this->store1->users()->attach($this->staff1->id, ['role' => 'staff', 'is_active' => true]);

        // 3. Toko 2
        $this->store2 = Store::create([
            'name' => 'Toko 2 Barokah Snack',
            'code' => 'STORE-02',
            'is_active' => true,
        ]);

        $this->owner2 = User::create([
            'name' => 'Owner Toko 2',
            'email' => 'owner2@test.com',
            'password' => Hash::make('password123'),
            'global_role' => 'user',
        ]);
        $this->store2->users()->attach($this->owner2->id, ['role' => 'owner', 'is_active' => true]);
    }

    /**
     * Test 1: Registrasi pemilik toko publik dan transaksi pembuatan toko
     */
    public function test_user_can_register_new_store()
    {
        $response = $this->post('/register', [
            'name' => 'Pemilik Baru',
            'email' => 'baru@toko.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'store_name' => 'Toko Baru Makmur',
            'store_phone' => '081299998888',
            'store_address' => 'Jl. Baru No. 1',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'baru@toko.com', 'global_role' => 'user']);
        $this->assertDatabaseHas('stores', ['name' => 'Toko Baru Makmur']);
    }

    /**
     * Test 2: Login berhasil dan diarahkan ke dashboard
     */
    public function test_user_can_login()
    {
        $response = $this->post('/login', [
            'email' => 'owner1@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->owner1);
    }

    /**
     * Test 3: Multi-Tenancy - Toko 1 tidak dapat melihat atau mengakses data Toko 2
     */
    public function test_tenant_data_isolation()
    {
        // Buat produk di Toko 2
        $productStore2 = Product::create([
            'store_id' => $this->store2->id,
            'sku' => 'SECRET-01',
            'name' => 'Produk Rahasia Toko 2',
            'unit' => 'pcs',
            'stock' => 10,
            'minimum_stock' => 2,
            'purchase_price' => 50000,
        ]);

        // Login sebagai Owner Toko 1
        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id]);

        // Akses daftar produk
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertDontSee('Produk Rahasia Toko 2');

        // Upaya manipulasi ID langsung di URL menuju produk Toko 2
        $tamperResponse = $this->get('/products/' . $productStore2->id . '/detail');
        $tamperResponse->assertStatus(404); // Wajib 404 karena diproteksi where('store_id', activeStoreId)
    }

    /**
     * Test 4: RBAC - Staff tidak dapat mengakses menu khusus Owner (seperti Manajemen Pegawai)
     */
    public function test_rbac_staff_cannot_access_owner_only_features()
    {
        $this->actingAs($this->staff1)
            ->withSession(['active_store_id' => $this->store1->id]);

        $response = $this->get('/staff');
        $response->assertStatus(403);
    }

    /**
     * Test 5: Transaksi Stok Masuk - Menambah stok secara presisi
     */
    public function test_stock_in_increases_quantity()
    {
        $product = Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'TEST-IN',
            'name' => 'Barang Masuk Test',
            'unit' => 'pcs',
            'stock' => 10,
            'minimum_stock' => 5,
        ]);

        $this->actingAs($this->staff1)
            ->withSession(['active_store_id' => $this->store1->id]);

        $response = $this->post('/transactions/in', [
            'transaction_date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 15,
            'unit_price' => 20000,
            'supplier' => 'PT Supplier Utama',
        ]);

        $response->assertRedirect('/transactions/history');
        $this->assertEquals(25, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_transactions', [
            'store_id' => $this->store1->id,
            'type' => 'in',
        ]);
    }

    /**
     * Test 6: Transaksi Stok Keluar - Mengurangi stok dan memvalidasi rumus akhir
     */
    public function test_stock_out_decreases_quantity()
    {
        $product = Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'TEST-OUT',
            'name' => 'Barang Keluar Test',
            'unit' => 'pcs',
            'stock' => 30,
            'minimum_stock' => 5,
        ]);

        $this->actingAs($this->staff1)
            ->withSession(['active_store_id' => $this->store1->id]);

        $response = $this->post('/transactions/out', [
            'transaction_date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 12,
            'reason' => 'Penjualan Pelanggan',
        ]);

        $response->assertRedirect('/transactions/history');
        // Rumus: Stok Akhir = 30 - 12 = 18
        $this->assertEquals(18, $product->fresh()->stock);
    }

    /**
     * Test 7: Transaksi Stok Keluar Ditolak Jika Stok Tidak Cukup (Mencegah Stok Negatif)
     */
    public function test_stock_out_fails_when_insufficient_stock()
    {
        $product = Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'TEST-FAIL',
            'name' => 'Barang Terbatas',
            'unit' => 'pcs',
            'stock' => 5,
            'minimum_stock' => 2,
        ]);

        $this->actingAs($this->staff1)
            ->withSession(['active_store_id' => $this->store1->id]);

        // Coba mengeluarkan 10 padahal stok hanya 5
        $response = $this->post('/transactions/out', [
            'transaction_date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 10,
            'reason' => 'Penjualan Pelanggan',
        ]);

        // Stok produk tidak boleh berubah dan harus tetap 5 (tidak boleh negatif)
        $this->assertEquals(5, $product->fresh()->stock);
        $response->assertSessionHas('error');
    }

    /**
     * Test 8: Status Notifikasi Stok Akurat
     */
    public function test_stock_notification_status()
    {
        $safeProd = Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'S1',
            'name' => 'Aman',
            'unit' => 'pcs',
            'stock' => 20,
            'minimum_stock' => 5,
        ]);
        $this->assertEquals('safe_stock', $safeProd->stock_status);

        $lowProd = Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'L1',
            'name' => 'Menipis',
            'unit' => 'pcs',
            'stock' => 4,
            'minimum_stock' => 5,
        ]);
        $this->assertEquals('low_stock', $lowProd->stock_status);

        $outProd = Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'O1',
            'name' => 'Habis',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 5,
        ]);
        $this->assertEquals('out_of_stock', $outProd->stock_status);
    }
}

