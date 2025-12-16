<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * Display a listing of user addresses
     */
    public function index()
    {
        $addresses = Auth::user()->addresses()->orderBy('is_default', 'desc')->get();
        
        return view('address.index', compact('addresses'));
    }

    /**
     * ✅ Store a newly created address
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'receiver_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_text' => 'required|string',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
        ], [
            'receiver_name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'address_text.required' => 'Alamat lengkap wajib diisi.',
        ]);

        // Cek apakah user sudah punya alamat
        $hasExistingAddress = Auth::user()->addresses()->count() > 0;

        // Buat alamat baru
        $address = Auth::user()->addresses()->create([
            'receiver_name' => $validated['receiver_name'],
            'phone' => $validated['phone'],
            'address_text' => $validated['address_text'],
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'is_default' => !$hasExistingAddress, // Set default jika ini alamat pertama
        ]);

        // Redirect kembali dengan success message
        return back()->with('success', 'Alamat berhasil ditambahkan!');
    }

    /**
     * ✅ Update the specified address
     */
    public function update(Request $request, Address $address)
    {
        // Pastikan alamat milik user yang login
        if ($address->user_id !== Auth::id()) {
            return back()->with('error', 'Alamat tidak ditemukan.');
        }

        // Validasi input
        $validated = $request->validate([
            'receiver_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_text' => 'required|string',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
        ]);

        // Update alamat
        $address->update($validated);

        return back()->with('success', 'Alamat berhasil diperbarui!');
    }

    /**
     * ✅ Set address as default
     */
    public function setDefault(Address $address)
    {
        // Pastikan alamat milik user yang login
        if ($address->user_id !== Auth::id()) {
            return back()->with('error', 'Alamat tidak ditemukan.');
        }

        // Set semua alamat user menjadi tidak default
        Auth::user()->addresses()->update(['is_default' => false]);

        // Set alamat ini sebagai default
        $address->update(['is_default' => true]);

        return back()->with('success', 'Alamat default berhasil diubah!');
    }

    /**
     * ✅ Remove the specified address
     */
    public function destroy(Address $address)
    {
        // Pastikan alamat milik user yang login
        if ($address->user_id !== Auth::id()) {
            return back()->with('error', 'Alamat tidak ditemukan.');
        }

        // Cek apakah alamat yang dihapus adalah default
        $wasDefault = $address->is_default;

        // Hapus alamat
        $address->delete();

        // Jika alamat yang dihapus adalah default, set alamat lain sebagai default
        if ($wasDefault) {
            $newDefault = Auth::user()->addresses()->first();
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Alamat berhasil dihapus!');
    }
}
