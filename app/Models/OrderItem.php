<?php

namespace App\Models;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_size',
        'product_image',
        'qty',
        'price',
        'subtotal',
    ];

    protected $casts = [
        'qty' => 'integer',
        'price' => 'integer',
        'subtotal' => 'integer',
    ];

    /**
     * RELASI: OrderItem belongs to Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * RELASI: OrderItem belongs to Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * ✅ ACCESSOR: Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * ✅ ACCESSOR: Get formatted subtotal
     */
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * ✅ ACCESSOR: Get product image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->product_image) {
            return asset('storage/' . $this->product_image);
        }
        
        // Fallback ke image produk asli jika ada
        if ($this->product && $this->product->image) {
            return asset('storage/' . $this->product->image);
        }
        
        // Default placeholder
        return asset('images/no-image.png');
    }

    /**
     * ✅ Check if product still exists
     */
    public function productExists()
    {
        return $this->product !== null;
    }

    /**
     * ✅ Get current product stock (if product still exists)
     */
    public function getCurrentStock()
    {
        return $this->product ? $this->product->stock : 0;
    }

    /**
     * ✅ Check if can reorder (stock available)
     */
    public function canReorder()
    {
        return $this->productExists() 
               && $this->product->stock >= $this->qty;
    }

    /**
     * ✅ Scope: For specific order
     */
    public function scopeForOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    /**
     * ✅ Scope: For specific product
     */
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * ✅ Calculate subtotal automatically
     */
    public function calculateSubtotal()
    {
        $this->subtotal = $this->price * $this->qty;
        return $this->subtotal;
    }

    /**
     * ✅ Boot method untuk auto-calculate subtotal
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-calculate subtotal sebelum save
        static::saving(function ($orderItem) {
            if ($orderItem->price && $orderItem->qty) {
                $orderItem->subtotal = $orderItem->price * $orderItem->qty;
            }
        });
    }
}
