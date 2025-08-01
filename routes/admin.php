<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DiscountController;
Route::prefix('admin')
    ->name('admin.')
    // ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // المنتجات
        Route::resource('products', ProductController::class);
        Route::get('products/{id}/reviews', [ProductController::class, 'reviews'])
            ->name('products.reviews');

        // الطلبات
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

        // المستخدمون
        Route::resource('users', UserController::class)->only(['index', 'edit', 'update']);

        // الإعدادات
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('discounts', DiscountController::class);
    });
