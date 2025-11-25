<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->json('products');
            $table->integer('total_price');
            $table->text('delivery_address');
            $table->enum('delivery_point', ['point_a', 'point_b', 'point_c', 'home_delivery']);
            $table->enum('status', ['order taken', 'order shipped', 'order delivered'])->default('order taken');
            $table->string('payment_method')->default('whatsapp');
            $table->string('payment_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
