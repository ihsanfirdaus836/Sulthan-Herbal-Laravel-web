<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Tampilkan halaman keranjang
    public function index()
    {
        $user = auth()->user();

        // Ambil atau buat cart milik user
        $cart = $user->cart()->firstOrCreate([]);

        // Muat relasi items + product
        $cart->load('items.product');

        return view('cart', compact('cart'));
    }

    // Tambahkan produk ke keranjang
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
        ]);

        $user    = $request->user();
        $product = Product::findOrFail($request->product_id);

        // Ambil / buat cart user
        $cart = $user->cart()->firstOrCreate([]);

        // Cari item yang sama di cart ini
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $newQty = $item->qty + $request->qty;

            $item->update([
                'qty'      => $newQty,
                'subtotal' => $newQty * $item->price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'qty'        => $request->qty,
                'price'      => $product->price,
                'subtotal'   => $request->qty * $product->price,
            ]);
        }

        // Return JSON untuk AJAX, redirect untuk form biasa
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Ditambahkan ke keranjang!'
            ], 200);
        }

        return back()->with('success', 'Ditambahkan ke keranjang!');
    }

    // Update jumlah item di keranjang
    public function update(Request $request, CartItem $cartItem)
    {
        // Pastikan item milik user yang login
        abort_if($cartItem->cart->user_id !== auth()->id(), 403);

        // Mode tombol plus/minus: pakai "action"
        if ($request->filled('action')) {
            $action = $request->input('action');

            if ($action === 'increase') {
                $newQty = $cartItem->qty + 1;
            } elseif ($action === 'decrease') {
                $newQty = $cartItem->qty - 1;
            } else {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Aksi tidak valid.'
                    ], 400);
                }
                return back()->with('error', 'Aksi tidak valid.');
            }

            // Jika kurang dari 1, hapus item
            if ($newQty < 1) {
                $cartItem->delete();

                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'qty' => 0,
                        'deleted' => true,
                        'message' => 'Item dihapus dari keranjang.'
                    ], 200);
                }

                return back()->with('success', 'Item dihapus dari keranjang.');
            }

            $cartItem->update([
                'qty'      => $newQty,
                'subtotal' => $newQty * $cartItem->price,
            ]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'qty' => $newQty,
                    'message' => 'Jumlah diperbarui!'
                ], 200);
            }

            return back()->with('success', 'Jumlah diperbarui!');
        }

        // Mode form manual: pakai field "qty"
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cartItem->update([
            'qty'      => $request->qty,
            'subtotal' => $request->qty * $cartItem->price,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'qty' => $request->qty,
                'message' => 'Jumlah diperbarui!'
            ], 200);
        }

        return back()->with('success', 'Jumlah diperbarui!');
    }

    // Hapus satu item dari keranjang
    public function destroy(CartItem $cartItem)
    {
        // Pastikan item milik user yang login
        abort_if($cartItem->cart->user_id !== auth()->id(), 403);

        $cartItem->delete();

        // Return JSON untuk AJAX, redirect untuk form biasa
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item dihapus dari keranjang!'
            ], 200);
        }

        return back()->with('success', 'Item dihapus dari keranjang!');
    }

    // Hapus banyak item sekaligus
    public function bulkDelete(Request $request)
    {
        $items = json_decode($request->items, true);

        if (!is_array($items) || empty($items)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Tidak ada item yang dipilih.'
                ], 400);
            }
            return back()->with('error', 'Tidak ada item yang dipilih.');
        }

        CartItem::whereIn('id', $items)
            ->whereHas('cart', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item berhasil dihapus.'
            ], 200);
        }

        return back()->with('success', 'Item berhasil dihapus.');
    }

    // (Opsional) Beli Sekarang: buat/bersihkan cart lalu langsung ke checkout
    public function buyNow(Request $request, $productId)
    {
        $user = $request->user();

        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($productId);

        // Ambil / buat cart user
        $cart = $user->cart()->firstOrCreate([]);

        // Opsional: kosongkan cart agar hanya berisi produk ini
        $cart->items()->delete();

        $cart->items()->create([
            'product_id' => $product->id,
            'qty'        => $request->qty,
            'price'      => $product->price,
            'subtotal'   => $request->qty * $product->price,
        ]);

        return redirect()->route('checkout.index');
    }
}
