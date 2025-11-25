<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OfferController;

Route::prefix('admin')->group(function(){
    Route::post('login',[AdminController::class,'login']);
    Route::post('logout',[AdminController::class,'logout']);
    Route::get('dashboard-stats', [AdminController::class, 'dashboardStats']);
});

Route::apiResource('customers', CustomerController::class);
Route::apiResource('orders', OrderController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('offers', OfferController::class);

