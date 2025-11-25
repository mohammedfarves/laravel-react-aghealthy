<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('productName');
    $table->string('packName');
    $table->string('weight');
    $table->integer('proteinIntake');
    $table->string('availableDay');
    $table->string('availableTime');
    $table->integer('singleOrder')->nullable();
    $table->integer('weeklySubscription')->nullable();
    $table->integer('monthlySubscription')->nullable();
    $table->string('imagePath')->nullable();
    $table->json('ingredients')->nullable();
    $table->json('discounts')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
