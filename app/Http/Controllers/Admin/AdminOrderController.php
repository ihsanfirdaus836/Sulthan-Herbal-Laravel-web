<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of orders
     */
    public function index(Request $request)
    {
        //  Query builder dengan eager loading
        $query = Order::with(['user', 'items', 'address'])
            ->orderBy('created_at', 'desc');

        //  Filter Search (order number atau customer name)
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        //  Filter Status Order
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        //  Filter Payment Status
        if ($request->has('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        //  Paginate
        $orders = $query->paginate(10);

        return view('admin.pesanan', compact('orders'));
    }

    /**
     * Display the specified order
     */
    public function show($id)
    {
        //  Eager load semua relasi
        $order = Order::with(['user', 'items', 'address'])
            ->findOrFail($id);

        return view('admin.pesanan-detail', compact('order'));
    }

    /**
     * Ship the order (update status to shipped)
     */
    public function ship(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Validasi
        $validated = $request->validate([
            'tracking_number' => 'required|string|max:255',
        ], [
            'tracking_number.required' => 'Nomor resi wajib diisi.',
        ]);

        // Cek apakah sudah dibayar
        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'Pesanan belum dibayar, tidak dapat dikirim.');
        }

        // Cek apakah status masih processing
        if ($order->status !== 'processing') {
            return back()->with('error', 'Pesanan dengan status "' . $order->status_label . '" tidak dapat dikirim.');
        }

        // Update status dan tracking number
        $order->update([
            'status' => 'shipped',
            'tracking_number' => $validated['tracking_number'],
            'shipped_at' => now(),
        ]);

        return back()->with('success', 'Pesanan berhasil dikirim! Nomor resi: ' . $validated['tracking_number']);
    }

    /**
     * Update order status manually
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
