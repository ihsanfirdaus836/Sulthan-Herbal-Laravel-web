<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Tampilkan halaman checkout (hanya untuk user yang login)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // === EAGER LOAD ADDRESSES ===
        $user->load('addresses'); // Load relasi addresses untuk prevent error

        // Ambil cart beserta items dan product
        $cart = Cart::with('items.product')
            ->where('user_id', $user->id)
            ->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        // Filter items jika ada parameter dari cart (item yang dicentang)
        if ($request->has('items')) {
            $selectedItemIds = json_decode($request->items, true);
            
            if (!is_array($selectedItemIds) || empty($selectedItemIds)) {
                return redirect()->route('cart.index')->with('error', 'Silakan pilih item untuk checkout.');
            }

            // Filter hanya item yang dipilih
            $cart->setRelation('items', $cart->items->whereIn('id', $selectedItemIds));
        }

        // Cek lagi setelah filter
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Silakan pilih item untuk checkout.');
        }

        // === STOCK VALIDATION ===
        $stockErrors = [];
        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->qty) {
                $stockErrors[] = "Produk '{$item->product->title}' stok tidak mencukupi. Tersedia: {$item->product->stock}, diminta: {$item->qty}";
            }
        }

        if (!empty($stockErrors)) {
            return redirect()->route('cart.index')
                ->withErrors($stockErrors)
                ->with('error', 'Beberapa produk di keranjang stoknya tidak mencukupi. Silakan sesuaikan jumlah.');
        }

        // Hitung total dari item yang dipilih
        $totalPrice = $cart->items->sum('subtotal');
        
        // Ambil alamat default user
        $defaultAddress = Address::where('user_id', $user->id)
            ->where('is_default', true)
            ->first();

        // Opsi pengiriman dengan harga masing-masing
        $shippingOptions = [
            'ekonomi' => 12000,
            'prioritas' => 20000,
            'express' => 30000,
        ];

        // Default shipping (ekonomi)
        $shipping = $shippingOptions['ekonomi'];

        // Hitung grand total
        $grandTotal = $totalPrice + $shipping;

        return view('checkout', compact(
            'defaultAddress',
            'cart',
            'totalPrice',
            'shipping',
            'shippingOptions',
            'grandTotal'
        ));
    }

    /**
     * Proses checkout (buat order)
     */
    public function store(Request $request)
    {
        // ✅ LOGGING: Method dipanggil
        Log::info('========================================');
        Log::info('CHECKOUT STORE METHOD CALLED');
        Log::info('========================================');
        Log::info('Request All Data:', $request->all());
        
        $user = $request->user();
        Log::info('User Info:', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        // === VALIDATION ===
        try {
            $validated = $request->validate([
                'address_id'      => 'required|exists:addresses,id',
                'payment_method'  => 'required|in:cod,transfer,bsi_va,gopay,dana',
                'shipping_method' => 'required|in:ekonomi,prioritas,express',
                'shipping_price'  => 'required|integer|min:0',
                'items'           => 'nullable|string',
            ], [
                'address_id.required' => 'Silakan pilih alamat pengiriman terlebih dahulu',
                'address_id.exists' => 'Alamat yang dipilih tidak valid',
                'payment_method.required' => 'Silakan pilih metode pembayaran',
                'payment_method.in' => 'Metode pembayaran tidak valid',
                'shipping_method.required' => 'Silakan pilih metode pengiriman',
                'shipping_method.in' => 'Metode pengiriman tidak valid',
                'shipping_price.required' => 'Harga pengiriman tidak valid',
                'shipping_price.integer' => 'Harga pengiriman harus berupa angka',
            ]);
            
            Log::info('Validation Passed:', $validated);
            
        } catch (ValidationException $e) {
            Log::error('Validation Failed:', $e->errors());
            
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Mohon lengkapi semua data yang diperlukan');
        }

        // Pastikan address milik user yang login
        $address = $user->addresses()->find($request->address_id);
        
        if (!$address) {
            Log::error('Address Not Found:', ['address_id' => $request->address_id]);
            
            return back()
                ->with('error', 'Alamat yang dipilih tidak valid atau bukan milik Anda')
                ->withInput();
        }
        
        Log::info('Address Found:', [
            'address_id' => $address->id,
            'label' => $address->label
        ]);

        // Ambil cart dengan items
        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            Log::error('Cart Empty or Not Found');
            
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kosong.');
        }
        
        Log::info('Cart Found:', [
            'cart_id' => $cart->id,
            'items_count' => $cart->items->count()
        ]);

        // Filter item yang di-checkout (hanya yang dicentang di cart)
        if ($request->filled('items')) {
            $checkoutItemIds = json_decode($request->items, true);
            if (is_array($checkoutItemIds) && !empty($checkoutItemIds)) {
                $cart->setRelation('items', $cart->items->whereIn('id', $checkoutItemIds));
                Log::info('Items Filtered:', ['selected_items' => $checkoutItemIds]);
            }
        }

        // Validasi ada item yang dipilih
        if ($cart->items->isEmpty()) {
            Log::error('No Items Selected for Checkout');
            
            return back()
                ->with('error', 'Tidak ada item yang dipilih untuk checkout.')
                ->withInput();
        }

        // === STOCK VALIDATION BEFORE CHECKOUT ===
        $stockErrors = [];
        foreach ($cart->items as $item) {
            // Cek stok terbaru dari database
            $currentStock = Product::find($item->product_id)->stock;
            
            Log::info('Stock Check:', [
                'product_id' => $item->product_id,
                'product_name' => $item->product->title,
                'current_stock' => $currentStock,
                'requested_qty' => $item->qty
            ]);
            
            if ($currentStock < $item->qty) {
                $stockErrors[] = "Produk '{$item->product->title}' stok tidak mencukupi. Tersedia: {$currentStock}, diminta: {$item->qty}";
            }
        }

        if (!empty($stockErrors)) {
            Log::error('Stock Validation Failed:', $stockErrors);
            
            return back()
                ->withErrors($stockErrors)
                ->with('error', 'Stok tidak mencukupi untuk beberapa produk. Silakan sesuaikan jumlah di keranjang.')
                ->withInput();
        }

        // Hitung total harga item
        $totalPrice = $cart->items->sum('subtotal');

        // Validasi shipping price dengan method
        $shippingOptions = [
            'ekonomi' => 12000,
            'prioritas' => 20000,
            'express' => 30000,
        ];

        $expectedShippingPrice = $shippingOptions[$request->shipping_method] ?? 0;
        
        if ($request->shipping_price != $expectedShippingPrice) {
            Log::error('Shipping Price Mismatch:', [
                'expected' => $expectedShippingPrice,
                'received' => $request->shipping_price
            ]);
            
            return back()
                ->with('error', 'Harga pengiriman tidak sesuai. Silakan refresh halaman.')
                ->withInput();
        }

        $shippingCost = $request->shipping_price;
        $adminFee   = 0;
        $grandTotal = $totalPrice + $shippingCost + $adminFee;
        
        Log::info('Price Calculation:', [
            'total_price' => $totalPrice,
            'shipping_cost' => $shippingCost,
            'admin_fee' => $adminFee,
            'grand_total' => $grandTotal
        ]);

        // ✅ START TRANSACTION
        Log::info('Starting Database Transaction...');
        DB::beginTransaction();
        
        try {
            // === GENERATE ORDER NUMBER ===
            $orderNumber = Order::generateOrderNumber();
            Log::info('Order Number Generated:', ['order_number' => $orderNumber]);

            // === CREATE ORDER ===
            Log::info('Creating Order...');
            $order = Order::create([
                'user_id'         => $user->id,
                'address_id'      => $address->id,
                'order_number'    => $orderNumber,
                'total_price'     => $totalPrice,
                'shipping_method' => $request->shipping_method,
                'shipping_cost'   => $shippingCost,
                'admin_fee'       => $adminFee,
                'grand_total'     => $grandTotal,
                'payment_method'  => $request->payment_method,
                'payment_status'  => 'pending',
                'status'          => 'pending',
            ]);

            Log::info('Order Created Successfully:', [
                'order_id' => $order->id,
                'order_number' => $order->order_number
            ]);

            // === CREATE ORDER ITEMS + KURANGI STOCK ===
            Log::info('Creating Order Items...');
            foreach ($cart->items as $item) {
                // Lock product untuk prevent race condition
                $product = Product::lockForUpdate()->find($item->product_id);
                
                Log::info('Processing Product:', [
                    'product_id' => $product->id,
                    'product_name' => $product->title,
                    'current_stock' => $product->stock,
                    'qty_to_deduct' => $item->qty
                ]);
                
                if ($product->stock < $item->qty) {
                    throw new \Exception("Stok produk '{$product->title}' tidak mencukupi");
                }

                // Simpan order item dengan SNAPSHOT data produk
                $orderItem = $order->items()->create([
                    'product_id'    => $product->id,
                    'product_name'  => $product->title,
                    'product_size'  => $product->size,
                    'product_image' => $product->image,
                    'qty'           => $item->qty,
                    'price'         => $item->price,
                    'subtotal'      => $item->subtotal,
                ]);

                Log::info('Order Item Created:', [
                    'order_item_id' => $orderItem->id,
                    'product_name' => $orderItem->product_name,
                    'qty' => $orderItem->qty
                ]);

                // Kurangi stok produk
                $product->decrement('stock', $item->qty);
                
                Log::info('Stock Decremented:', [
                    'product_id' => $product->id,
                    'new_stock' => $product->fresh()->stock
                ]);
            }

            // === HAPUS CART ITEMS ===
            Log::info('Deleting Cart Items...');
            $deletedCount = $cart->items()->whereIn('id', $cart->items->pluck('id'))->delete();
            Log::info('Cart Items Deleted:', ['count' => $deletedCount]);

            // ✅ COMMIT TRANSACTION
            DB::commit();
            Log::info('Transaction Committed Successfully!');
            Log::info('========================================');

            return redirect()
                ->route('order.success', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Nomor order: ' . $orderNumber);
                
        } catch (\Exception $e) {
            // ✅ ROLLBACK TRANSACTION
            DB::rollBack();
            
            Log::error('========================================');
            Log::error('CHECKOUT ERROR - TRANSACTION ROLLED BACK');
            Log::error('========================================');
            Log::error('Error Message:', ['message' => $e->getMessage()]);
            Log::error('Error File:', ['file' => $e->getFile()]);
            Log::error('Error Line:', ['line' => $e->getLine()]);
            Log::error('Error Trace:', ['trace' => $e->getTraceAsString()]);
            Log::error('========================================');
            
            return back()
                ->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Halaman sukses order
     */
    public function success($orderId)
    {
        Log::info('Order Success Page Accessed:', ['order_id' => $orderId]);
        
        $userId = auth()->id();

        // Pastikan order milik user yang login
        $order = Order::with('items.product', 'address')
            ->where('id', $orderId)
            ->where('user_id', $userId)
            ->firstOrFail();

        Log::info('Order Retrieved:', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'items_count' => $order->items->count()
        ]);

        return view('order-success', compact('order'));
    }
}
