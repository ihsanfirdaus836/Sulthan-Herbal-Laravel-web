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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Foreign Keys
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('restrict');
            
            // Product Snapshot (data saat order dibuat)
            $table->string('product_name');
            $table->string('product_size')->nullable();
            $table->string('product_image')->nullable();
            
            // Order Item Details
            $table->integer('qty');
            $table->integer('price'); // Harga per unit saat order
            $table->integer('subtotal'); // qty * price
            
            $table->timestamps();
            
            // Indexes untuk performa query
            $table->index('order_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
