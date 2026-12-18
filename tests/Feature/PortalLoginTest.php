<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalLoginTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Super Admin', 'email' => 'admin@stokin.id',
            'password' => Hash::make('password123'), 'global_role' => 'superadmin',
        ]);

        $store = Store::create(['name' => 'Toko Uji', 'code' => 'UJI-01', 'is_active' => true]);
        $this->owner = User::create([
            'name' => 'Pemilik Uji', 'email' => 'owner@uji.com',
            'password' => Hash::make('password123'), 'global_role' => 'user',
        ]);
        $store->users()->attach($this->owner->id, ['role' => 'owner', 'is_active' => true]);
    }

    public function test_public_pages_render()
    {
        $this->get('/')->assertOk()->assertSee('stock-demo', false);
        $this->get('/kebijakan-privasi')->assertOk();
        $this->get('/syarat-ketentuan')->assertOk();
    }

    public function test_two_login_forms_are_different()
    {
        $this->get('/login')->assertOk()
            ->assertSee('Masuk ke toko Anda')
            ->assertDontSee('Portal Super Admin');

        $this->get('/admin/login')->assertOk()
            ->assertSee('Portal Super Admin')
            ->assertDontSee('Daftarkan toko baru');
    }

    public function test_password_toggle_exists_on_all_auth_forms()
    {
        foreach (['/login', '/admin/login', '/register'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('data-pw-toggle', false)
                ->assertSee('password-toggle.js', false);
        }
    }

    public function test_admin_can_login_via_admin_portal()
    {
        $this->post('/admin/login', ['email' => 'admin@stokin.id', 'password' => 'password123'])
            ->assertRedirect('/superadmin/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_store_owner_cannot_login_via_admin_portal()
    {
        // Tanpa header Referer, agar tidak bergantung pada back()
        $this->post('/admin/login', ['email' => 'owner@uji.com', 'password' => 'password123'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_cannot_login_via_umkm_portal()
    {
        $this->post('/login', ['email' => 'admin@stokin.id', 'password' => 'password123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_store_owner_still_logs_in_via_umkm_portal()
    {
        $this->post('/login', ['email' => 'owner@uji.com', 'password' => 'password123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->owner);
    }

    public function test_inactive_store_user_is_sent_back_to_login_form()
    {
        \App\Models\Store::query()->update(['is_active' => false]);

        $this->post('/login', ['email' => 'owner@uji.com', 'password' => 'password123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_on_admin_area_is_sent_to_admin_portal()
    {
        $this->get('/superadmin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_error_page_is_friendly()
    {
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }
}
