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
            $table->unsignedBigInteger('uid');
            $table->timestamp('order_date');
            $table->text('shipping_address');
            $table->decimal('total_item_amount')->nullable();
            $table->decimal('payment_amount')->nullable();
            $table->decimal('change')->nullable();
            $table->enum('status', ['CART', 'PROCESSING', 'SHIPPED', 'DELIVERED']);
            $table->timestamps();

            $table->foreign('uid')->references('id')->on('users');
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
