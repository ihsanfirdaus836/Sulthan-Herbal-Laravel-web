<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Tampilkan semua pesanan user yang login
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Ambil orders dengan eager loading untuk performa
        $orders = Order::with(['items', 'address'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        Log::info('User accessing orders page', [
            'user_id' => $user->id,
            'total_orders' => $orders->total()
        ]);

        return view('pesanan', compact('orders'));
    }

    /**
     * Detail pesanan
     */
    public function show($id)
    {
        $user = auth()->user();

        $order = Order::with(['items.product', 'address'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('order-detail', compact('order'));
    }

    /**
     * Cancel order (hanya untuk status pending)
     */
    public function cancel(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Hanya bisa cancel jika status pending atau processing
        if (!$order->canBeCancelled()) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses atau sudah dibayar.');
        }

        // Gunakan method cancel dari model
        $success = $order->cancel('Dibatalkan oleh user');

        if ($success) {
            Log::info('Order cancelled by user', [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'order_number' => $order->order_number
            ]);

            return back()->with('success', 'Pesanan berhasil dibatalkan. Stok produk telah dikembalikan.');
        }

        return back()->with('error', 'Gagal membatalkan pesanan.');
    }

    /**
     * Confirm order received (untuk status shipped)
     */
    public function confirmReceived(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Hanya bisa confirm jika status shipped
        if (!$order->canBeConfirmed()) {
            return back()->with('error', 'Pesanan belum dalam status pengiriman.');
        }

        // Gunakan method markAsDelivered dari model
        $order->markAsDelivered();

        Log::info('Order confirmed received by user', [
            'user_id' => $user->id,
            'order_id' => $order->id,
            'order_number' => $order->order_number
        ]);

        return back()->with('success', 'Terima kasih! Pesanan telah dikonfirmasi diterima.');
    }
    public function pay(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Cek apakah sudah dibayar
        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan sudah dibayar sebelumnya.');
        }

        // Mark as paid menggunakan method dari model
        $order->markAsPaid();

        // Update status order menjadi processing jika masih pending
        if ($order->status === 'pending') {
            $order->markAsProcessing();
        }

        Log::info('Order marked as paid by user', [
            'user_id' => $user->id,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'paid_at' => $order->paid_at
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan Anda sedang diproses.');
    }
}
