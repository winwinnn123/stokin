<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FinalizationVerificationTest extends TestCase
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

        $this->superAdmin = User::create([
            'name' => 'Super Admin StokIn',
            'email' => 'admin@stokin.id',
            'password' => Hash::make('password123'),
            'global_role' => 'superadmin',
        ]);

        $this->store1 = Store::create([
            'name' => 'Toko Berkah Sembako',
            'code' => 'BERKAH-01',
            'is_active' => true,
        ]);

        $this->owner1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@berkah.com',
            'password' => Hash::make('password123'),
            'global_role' => 'user',
        ]);
        $this->store1->users()->attach($this->owner1->id, ['role' => 'owner', 'is_active' => true]);

        $this->staff1 = User::create([
            'name' => 'Ahmad Kasir',
            'email' => 'ahmad@berkah.com',
            'password' => Hash::make('password123'),
            'global_role' => 'user',
        ]);
        $this->store1->users()->attach($this->staff1->id, ['role' => 'staff', 'is_active' => true]);

        $this->store2 = Store::create([
            'name' => 'Warung Barokah Snack',
            'code' => 'BAROKAH-02',
            'is_active' => true,
        ]);

        $this->owner2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@barokah.com',
            'password' => Hash::make('password123'),
            'global_role' => 'user',
        ]);
        $this->store2->users()->attach($this->owner2->id, ['role' => 'owner', 'is_active' => true]);
    }

    public function test_01_login_with_valid_credentials_redirects_to_role_dashboard()
    {
        $this->post('/login', [
            'email' => 'budi@berkah.com',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->owner1);
        $this->post('/logout');

        $this->post('/login', [
            'email' => 'ahmad@berkah.com',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->staff1);
        $this->post('/logout');

        $this->post('/admin/login', [
            'email' => 'admin@stokin.id',
            'password' => 'password123',
        ])->assertRedirect('/superadmin/dashboard');
        $this->assertAuthenticatedAs($this->superAdmin);
    }

    public function test_02_login_with_wrong_password_shows_error_message()
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'budi@berkah.com',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_03_logout_invalidates_session_and_prevents_back_access()
    {
        $this->post('/login', [
            'email' => 'budi@berkah.com',
            'password' => 'password123',
        ]);
        $this->assertAuthenticatedAs($this->owner1);

        $dashResponse = $this->get('/dashboard');
        $dashResponse->assertOk();
        $cacheControl = (string) $dashResponse->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();

        // Akses dashboard setelah logout wajib diarahkan ke login
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_04_accessing_protected_routes_without_login_redirects_to_login()
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/products')->assertRedirect('/login');
        $this->get('/categories')->assertRedirect('/login');
        $this->get('/staff')->assertRedirect('/login');
        $this->get('/superadmin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_05_accessing_dashboard_after_login_succeeds()
    {
        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Pemilik Toko');
    }

    public function test_06_loading_state_markup_and_script_present_on_product_crud()
    {
        $product = Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'LD-001',
            'name' => 'Gula Pasir 1kg',
            'unit' => 'bungkus',
            'stock' => 10,
            'minimum_stock' => 2,
            'purchase_price' => 15000,
        ]);

        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id]);

        $this->get('/products')
            ->assertOk()
            ->assertSee('products-loading-state', false)
            ->assertSee('product-crud.js', false);

        $this->get('/products/create')
            ->assertOk()
            ->assertSee('form-loading-banner', false)
            ->assertSee('data-loading-text="Menyimpan produk..."', false)
            ->assertSee('product-crud.js', false);

        $this->get("/products/{$product->id}/edit")
            ->assertOk()
            ->assertSee('form-loading-banner', false)
            ->assertSee('data-loading-text="Memperbarui produk..."', false)
            ->assertSee('product-crud.js', false);
    }

    public function test_07_error_state_validation_and_duplicate_sku_on_product_crud()
    {
        Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'DUP-01',
            'name' => 'Minyak Goreng 1L',
            'unit' => 'botol',
            'stock' => 5,
            'minimum_stock' => 2,
        ]);

        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id]);

        // Submit form kosong -> memicu validasi wajib isi
        $emptyRes = $this->from('/products/create')->post('/products', [
            'sku' => '',
            'name' => '',
            'unit' => '',
            'minimum_stock' => -1,
        ]);
        $emptyRes->assertRedirect('/products/create')
            ->assertSessionHasErrors(['sku', 'name', 'unit', 'minimum_stock']);

        // Mengikuti redirect untuk memastikan tampilan error state muncul
        $this->get('/products/create')
            ->assertOk()
            ->assertSee('Formulir belum lengkap atau tidak valid');

        // Submit SKU duplikat di toko yang sama
        $dupRes = $this->from('/products/create')->post('/products', [
            'sku' => 'DUP-01',
            'name' => 'Produk Lain',
            'unit' => 'pcs',
            'minimum_stock' => 3,
        ]);
        $dupRes->assertRedirect('/products/create')
            ->assertSessionHasErrors('sku');
    }

    public function test_08_empty_state_shows_distinct_messages_for_no_products_and_empty_search()
    {
        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id]);

        // Kondisi A: Toko belum memiliki produk sama sekali
        $this->get('/products')
            ->assertOk()
            ->assertSee('Belum ada produk')
            ->assertSee('Tambah Produk');

        // Tambahkan 1 produk, lalu cari kata kunci yang tidak ada
        Product::create([
            'store_id' => $this->store1->id,
            'sku' => 'BRS-001',
            'name' => 'Beras Pandan Wangi',
            'unit' => 'karung',
            'stock' => 10,
            'minimum_stock' => 2,
        ]);

        // Kondisi B: Hasil pencarian tidak ditemukan
        $this->get('/products?search=tidak-mungkin-ada-xyz')
            ->assertOk()
            ->assertSee('Produk tidak ditemukan')
            ->assertSee('Reset Pencarian');
    }

    public function test_09_product_crud_full_lifecycle_and_stock_protection()
    {
        $category = Category::create([
            'store_id' => $this->store1->id,
            'name' => 'Sembako',
        ]);

        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id]);

        // Create
        $this->post('/products', [
            'sku' => 'tepung-01',
            'name' => 'Tepung Terigu 1kg',
            'category_id' => $category->id,
            'unit' => 'bungkus',
            'minimum_stock' => 5,
            'purchase_price' => 12000,
            'description' => 'Tepung serbaguna',
        ])->assertRedirect('/products');

        $product = Product::where('store_id', $this->store1->id)->where('sku', 'TEPUNG-01')->first();
        $this->assertNotNull($product);
        $this->assertEquals(0, $product->stock);

        // Read Detail
        $this->get("/products/{$product->id}/detail")
            ->assertOk()
            ->assertSee('Tepung Terigu 1kg')
            ->assertSee('TEPUNG-01');

        // Update (coba kirim 'stock' => 999 secara curang; stok wajib tetap 0!)
        $this->put("/products/{$product->id}", [
            'sku' => 'TEPUNG-01',
            'name' => 'Tepung Terigu Premium 1kg',
            'category_id' => $category->id,
            'unit' => 'pack',
            'minimum_stock' => 8,
            'purchase_price' => 13500,
            'stock' => 999,
        ])->assertRedirect('/products');

        $product->refresh();
        $this->assertEquals('Tepung Terigu Premium 1kg', $product->name);
        $this->assertEquals(0, $product->stock);

        // Delete (soft delete)
        $this->delete("/products/{$product->id}")->assertRedirect('/products');
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_10_ui_adapts_by_role_superadmin_owner_staff()
    {
        // 1. Super Admin
        $this->actingAs($this->superAdmin)
            ->get('/superadmin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Super Admin')
            ->assertSee('Daftar Toko Terdaftar')
            ->assertDontSee('Stok Masuk')
            ->assertDontSee('Profil Toko');

        // 2. Pemilik Toko
        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Pemilik Toko')
            ->assertSee('Kategori')
            ->assertSee('Laporan')
            ->assertSee('Pegawai')
            ->assertSee('Profil Toko')
            ->assertSee('Tambah produk');

        // 3. Pegawai Toko
        $this->actingAs($this->staff1)
            ->withSession(['active_store_id' => $this->store1->id])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Pegawai')
            ->assertSee('Stok Masuk')
            ->assertSee('Stok Keluar')
            ->assertDontSee('Pegawai</span>', false)
            ->assertDontSee(route('categories.index'))
            ->assertDontSee(route('reports.index'))
            ->assertDontSee(route('staff.index'))
            ->assertDontSee(route('settings.store'))
            ->assertDontSee(route('products.create'));
    }

    public function test_11_rbac_prevents_direct_url_access_to_disallowed_features()
    {
        // Pegawai tidak boleh mengakses fitur khusus Owner maupun Super Admin
        $this->actingAs($this->staff1)
            ->withSession(['active_store_id' => $this->store1->id]);

        $this->get('/products/create')->assertStatus(403);
        $this->post('/products', ['sku' => 'X', 'name' => 'X', 'unit' => 'pcs', 'minimum_stock' => 1])->assertStatus(403);
        $this->get('/categories')->assertStatus(403);
        $this->get('/reports')->assertStatus(403);
        $this->get('/staff')->assertStatus(403);
        $this->get('/settings/store')->assertStatus(403);
        $this->get('/superadmin/dashboard')->assertStatus(403);

        // Pemilik Toko tidak boleh mengakses panel Super Admin
        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id]);
        $this->get('/superadmin/dashboard')->assertStatus(403);

        // Super Admin tidak menggunakan dashboard operasional pemilik toko
        $this->actingAs($this->superAdmin);
        $this->get('/dashboard')->assertStatus(403);
        $this->get('/products')->assertStatus(403);
    }

    public function test_12_multi_tenant_store_isolation_prevents_cross_store_access()
    {
        $catStore2 = Category::create([
            'store_id' => $this->store2->id,
            'name' => 'Snack Eksklusif',
        ]);

        $prodStore2 = Product::create([
            'store_id' => $this->store2->id,
            'category_id' => $catStore2->id,
            'sku' => 'SNK-99',
            'name' => 'Keripik Pisang Rahasia',
            'unit' => 'bungkus',
            'stock' => 25,
            'minimum_stock' => 5,
        ]);

        // Owner Toko 1 mencoba mengakses data Toko 2
        $this->actingAs($this->owner1)
            ->withSession(['active_store_id' => $this->store1->id]);

        $this->get('/products')->assertOk()->assertDontSee('Keripik Pisang Rahasia');
        $this->get("/products/{$prodStore2->id}/detail")->assertStatus(404);
        $this->get("/products/{$prodStore2->id}/edit")->assertStatus(404);
        $this->delete("/products/{$prodStore2->id}")->assertStatus(404);
        $this->delete("/categories/{$catStore2->id}")->assertStatus(404);

        // Manipulasi product_id toko lain pada transaksi stok masuk harus gagal & stok Toko 2 tidak berubah
        $this->post('/transactions/in', [
            'transaction_date' => now()->toDateString(),
            'product_id' => $prodStore2->id,
            'quantity' => 50,
        ]);
        $this->assertEquals(25, $prodStore2->fresh()->stock);
    }
}
