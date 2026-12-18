<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $storeId = session('active_store_id');
        $store = Store::findOrFail($storeId);

        $staffMembers = $store->users()
            ->wherePivot('role', 'staff')
            ->latest('store_user.created_at')
            ->paginate(10);

        return view('staff.index', compact('staffMembers', 'store'));
    }

    public function store(Request $request)
    {
        $storeId = session('active_store_id');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'Nama pegawai wajib diisi.',
            'email.required' => 'Email pegawai wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        try {
            DB::transaction(function () use ($validated, $storeId) {
                // Cek apakah user dengan email ini sudah ada
                $user = User::where('email', $validated['email'])->first();

                if (!$user) {
                    $user = User::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'password' => Hash::make($validated['password']),
                        'global_role' => 'user',
                    ]);
                }

                // Cek apakah sudah terhubung dengan toko ini
                $exists = DB::table('store_user')
                    ->where('store_id', $storeId)
                    ->where('user_id', $user->id)
                    ->exists();

                if ($exists) {
                    throw new \Exception('Pengguna dengan email ini sudah terdaftar sebagai anggota di toko ini.');
                }

                $store = Store::findOrFail($storeId);
                $store->users()->attach($user->id, [
                    'role' => 'staff',
                    'is_active' => true,
                ]);
            });

            return redirect()->route('staff.index')->with('success', 'Akun pegawai berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        $storeId = session('active_store_id');
        $store = Store::findOrFail($storeId);

        $staffUser = $store->users()->where('users.id', $id)->firstOrFail();

        if ($staffUser->pivot->role === 'owner') {
            return back()->with('error', 'Status pemilik toko tidak dapat diubah dari sini.');
        }

        $newStatus = !$staffUser->pivot->is_active;

        $store->users()->updateExistingPivot($staffUser->id, [
            'is_active' => $newStatus,
        ]);

        $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('staff.index')->with('success', "Akun pegawai {$staffUser->name} berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $storeId = session('active_store_id');
        $store = Store::findOrFail($storeId);

        $staffUser = $store->users()->where('users.id', $id)->firstOrFail();

        if ($staffUser->pivot->role === 'owner') {
            return back()->with('error', 'Pemilik toko tidak dapat dihapus.');
        }

        $store->users()->detach($staffUser->id);

        return redirect()->route('staff.index')->with('success', 'Pegawai berhasil dihapus dari toko.');
    }
}

