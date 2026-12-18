<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Super Admin memiliki portal login tersendiri (/admin/login)
            if ($user->isSuperAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Super Admin tidak dapat masuk lewat portal pengelola UMKM. Gunakan Portal Admin StokIn.',
                ])->withInput($request->only('email'));
            }

            // Cek keanggotaan toko aktif
            $store = $user->stores()
                ->wherePivot('is_active', true)
                ->where('stores.is_active', true)
                ->first();

            if (!$store) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda atau toko tempat Anda bernaung saat ini berstatus tidak aktif. Silakan hubungi admin.',
                ]);
            }

            // Simpan active_store_id ke sesi
            $request->session()->put('active_store_id', $store->id);

            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showAdminLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email administrator wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (Auth::user()->isSuperAdmin()) {
                $request->session()->regenerate();
                return redirect()->intended(route('superadmin.dashboard'));
            }

            // Akun valid tetapi bukan Super Admin: tolak tanpa membocorkan alasan
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Redirect eksplisit: setelah invalidate() sesi tidak lagi menyimpan URL sebelumnya
        return redirect()->route('admin.login')->withErrors([
            'email' => 'Email atau kata sandi salah, atau akun ini tidak memiliki akses administrator.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'store_name' => ['required', 'string', 'max:255'],
            'store_phone' => ['nullable', 'string', 'max:30'],
            'store_address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama pemilik wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'store_name.required' => 'Nama toko UMKM wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request, &$user, &$store) {
                // 1. Buat User (Pemilik Toko) - role global selalu 'user', tidak pernah superadmin dari register publik
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'global_role' => 'user',
                ]);

                // 2. Generate Store Code unik
                $baseCode = strtoupper(Str::slug(substr($validated['store_name'], 0, 8), ''));
                if (empty($baseCode)) {
                    $baseCode = 'TOKO';
                }
                $storeCode = $baseCode . '-' . rand(1000, 9999);

                // 3. Buat Toko
                $store = Store::create([
                    'name' => $validated['store_name'],
                    'code' => $storeCode,
                    'phone' => $validated['store_phone'] ?? null,
                    'address' => $validated['store_address'] ?? null,
                    'is_active' => true,
                ]);

                // 4. Sambungkan User ke Toko sebagai 'owner'
                $store->users()->attach($user->id, [
                    'role' => 'owner',
                    'is_active' => true,
                ]);

                // 5. Buat Kategori default untuk toko baru
                $store->categories()->createMany([
                    ['name' => 'Umum', 'description' => 'Kategori produk umum'],
                    ['name' => 'Bahan Baku', 'description' => 'Bahan baku produksi'],
                    ['name' => 'Barang Jadi', 'description' => 'Produk siap jual'],
                ]);
            });

            Auth::login($user);
            $request->session()->put('active_store_id', $store->id);

            return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Toko ' . $store->name . ' siap digunakan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat pendaftaran: ' . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        }
        return redirect()->route('dashboard');
    }
}

