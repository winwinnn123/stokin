<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreSettingsController extends Controller
{
    public function edit()
    {
        $storeId = session('active_store_id');
        $store = Store::findOrFail($storeId);

        return view('settings.store', compact('store'));
    }

    public function update(Request $request)
    {
        $storeId = session('active_store_id');
        $store = Store::findOrFail($storeId);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama toko wajib diisi.',
        ]);

        $store->update($validated);

        return redirect()->route('settings.store')->with('success', 'Profil toko berhasil diperbarui.');
    }
}

