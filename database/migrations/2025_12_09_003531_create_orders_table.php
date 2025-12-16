<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Foreign Keys
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('address_id')->constrained()->onDelete('restrict');
            
            // Order Details
            $table->string('order_number')->unique();
            $table->integer('total_price'); // Harga produk saja
            
            // Shipping Details
            $table->string('shipping_method')->default('ekonomi'); // ekonomi, prioritas, express
            $table->integer('shipping_cost')->default(0);
            
            // Additional Fees
            $table->integer('admin_fee')->default(0);
            $table->integer('grand_total'); // Total keseluruhan
            
            // Payment Details
            $table->string('payment_method'); // bsi_va, gopay, dana, cod, transfer
            $table->string('payment_status')->default('pending'); // pending, paid, failed
            $table->timestamp('paid_at')->nullable();
            
            // Order Status
            $table->enum('status', [
                'pending',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending');
            
            // Tracking & Notes
            $table->string('tracking_number')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes untuk performa query
            $table->index('order_number');
            $table->index(['user_id', 'status']);
            $table->index('payment_status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
