<?php

namespace App\Models;

use App\Models\OrderItem;
use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address_id',
        'order_number',
        'total_price',
        'shipping_method',
        'shipping_cost',
        'admin_fee',
        'grand_total',
        'payment_method',
        'payment_status',
        'paid_at',
        'status',
        'tracking_number',
        'notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total_price' => 'integer',
        'shipping_cost' => 'integer',
        'admin_fee' => 'integer',
        'grand_total' => 'integer',
    ];

    /**
     * RELASI: Order has many OrderItems
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * RELASI: Order belongs to Address
     */
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * RELASI: Order belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate nomor order unik
     * Format: INV-YYYYMMDD-XXXX
     */
    public static function generateOrderNumber()
    {
        $date = Carbon::now()->format('Ymd');
        
        // Cari order terakhir hari ini
        $lastOrder = self::whereDate('created_at', Carbon::today())
            ->orderBy('id', 'desc')
            ->first();

        // Increment dari order terakhir, atau mulai dari 1
        $count = $lastOrder 
            ? intval(substr($lastOrder->order_number, -4)) + 1 
            : 1;
        
        return 'INV-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Scope: Filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by payment status
     */
    public function scopePaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Scope: Filter by user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Recent orders (newest first)
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Scope: Orders within date range
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Check if order is paid
     */
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Check if order is pending payment
     */
    public function isPending()
    {
        return $this->payment_status === 'pending';
    }

    /**
     * Check if order can be cancelled
     */
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'processing']) 
               && $this->payment_status !== 'paid';
    }

    /**
     * Check if order can be confirmed (received by customer)
     */
    public function canBeConfirmed()
    {
        return $this->status === 'shipped';
    }

    /**
     * Check if order is completed
     */
    public function isCompleted()
    {
        return $this->status === 'delivered';
    }

    /**
     * Check if order is cancelled
     */
    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    /**
     * Get status badge color for UI (Tailwind classes)
     */
    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'processing' => 'bg-blue-100 text-blue-800',
            'shipped' => 'bg-purple-100 text-purple-800',
            'delivered' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get payment status badge color for UI (Tailwind classes)
     */
    public function getPaymentStatusBadgeClass()
    {
        return match($this->payment_status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            'refunded' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * ✅ ACCESSOR: Get status color (untuk badge di view)
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-400',
            'processing' => 'bg-blue-400',
            'shipped' => 'bg-purple-400',
            'delivered' => 'bg-green-400',
            'cancelled' => 'bg-red-400',
            default => 'bg-gray-400'
        };
    }

    /**
     * ✅ ACCESSOR: Get status label bahasa Indonesia
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Unknown'
        };
    }

    /**
     * ✅ ACCESSOR: Get payment status label bahasa Indonesia
     */
    public function getPaymentStatusLabelAttribute()
    {
        return match($this->payment_status) {
            'pending' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar',
            'failed' => 'Gagal',
            'refunded' => 'Dikembalikan',
            default => 'Unknown'
        };
    }

    /**
     * ✅ ACCESSOR: Get payment method label
     */
    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'cod' => 'Cash on Delivery (COD)',
            'transfer' => 'Transfer Bank',
            'bsi_va' => 'BSI Virtual Account',
            'gopay' => 'GoPay',
            'dana' => 'DANA',
            default => strtoupper($this->payment_method)
        };
    }

    /**
     * ✅ ACCESSOR: Get shipping method label
     */
    public function getShippingMethodLabelAttribute()
    {
        return match($this->shipping_method) {
            'ekonomi' => 'Ekonomi (7-14 hari)',
            'prioritas' => 'Prioritas (3-5 hari)',
            'express' => 'Express (1-2 hari)',
            default => ucfirst($this->shipping_method)
        };
    }

    /**
     * ✅ Get total items quantity
     */
    public function getTotalItemsAttribute()
    {
        return $this->items->sum('qty');
    }

    /**
     * ✅ Get formatted grand total
     */
    public function getFormattedGrandTotalAttribute()
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }

    /**
     * ✅ Mark order as paid
     */
    public function markAsPaid()
    {
        $this->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    /**
     * ✅ Mark order as processing
     */
    public function markAsProcessing()
    {
        $this->update(['status' => 'processing']);
    }

    /**
     * ✅ Mark order as shipped
     */
    public function markAsShipped($trackingNumber = null)
    {
        $this->update([
            'status' => 'shipped',
            'tracking_number' => $trackingNumber,
        ]);
    }

    /**
     * ✅ Mark order as delivered
     */
    public function markAsDelivered()
    {
        $this->update(['status' => 'delivered']);
    }

    /**
     * ✅ Cancel order and restore stock
     */
    public function cancel($reason = null)
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        // Kembalikan stok produk
        foreach ($this->items as $item) {
            if ($item->product) {
                $item->product->increment('stock', $item->qty);
            }
        }

        // Update status
        $this->update([
            'status' => 'cancelled',
            'notes' => $reason ?? 'Dibatalkan oleh user pada ' . now()->format('d/m/Y H:i'),
        ]);

        return true;
    }

    /**
     * ✅ Boot method untuk auto-generate order number
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate order number saat create
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = self::generateOrderNumber();
            }
        });
    }
}
