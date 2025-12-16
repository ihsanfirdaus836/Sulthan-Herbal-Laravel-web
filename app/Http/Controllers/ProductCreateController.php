<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductCreateController extends Controller
{
    /**
     * Tampilkan form create produk
     */
    public function create()
    {
        
        return view('admin.productdtl-penjual');
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'type' => 'required|string',
            'size' => 'required|string',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ], [
            'title.required' => 'Nama produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'type.required' => 'Tipe produk wajib diisi.',
            'size.required' => 'Ukuran produk wajib diisi.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka.',
            'image.required' => 'Gambar produk wajib diupload.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, atau png.',
            'image.max' => 'Ukuran gambar maksimal 4MB.',
        ]);

        try {
            // Upload image ke storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');

            // Simpan data produk
            $product = Product::create([
                'title' => $validated['title'],
                'price' => $validated['price'],
                'description' => $validated['description'],
                'type' => $validated['type'],
                'size' => $validated['size'],
                'stock' => $validated['stock'],
                'is_active' => true, // Default active
                'image' => $imagePath,
            ]);

            Log::info('Product created', [
                'admin_id' => auth()->id(),
                'product_id' => $product->id,
                'product_title' => $product->title,
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('Failed to create product', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan produk. Silakan coba lagi.');
        }
    }
}
