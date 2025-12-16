<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Tampilkan produk di halaman home (public) dengan search
     */
    public function index(Request $request)
    {
        // Query builder untuk produk aktif
        $query = Product::where('is_active', true);

        // ✅ SEARCH FUNCTIONALITY
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('size', 'like', "%{$search}%");
            });
        }

        // Get hasil dengan order terbaru
        $products = $query->orderBy('id', 'desc')->get();
        
        return view('home', compact('products'));
    }

    /**
     * Tampilkan detail produk (public)
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('productdtl', compact('product'));
    }

    // ========== ADMIN METHODS ==========

    /**
     * List semua produk untuk admin (termasuk yang inactive)
     */
    public function sellerList()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        
        // ✅ File: resources/views/admin/produk-penjual.blade.php
        return view('admin.produk-penjual', compact('products'));
    }

    /**
     * Toggle status aktif/nonaktif produk
     */
    public function toggle(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Checkbox only sends value if checked
        $product->is_active = $request->has('is_active') ? 1 : 0;
        $product->save();

        return back()->with('success', 'Status produk berhasil diubah!');
    }

    /**
     * Form edit produk
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        // ✅ File: resources/views/admin/Product-edit.blade.php
        // Perhatian: Nama file pakai huruf kapital "P"
        return view('admin.Product-edit', compact('product'));
    }

    /**
     * Update produk
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'type' => 'required|string',
            'size' => 'required|string',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096'
        ]);

        // Jika upload foto baru
        if ($request->hasFile('image')) {
            // Hapus foto lama jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Upload foto baru
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus file gambar jika ada
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Hapus dari database
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
