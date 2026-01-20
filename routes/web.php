<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return redirect('/login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    Route::get('/shop', [ShopController::class, 'index'])->name('shop');

    Route::post('/shop/buy', [ShopController::class, 'buy'])->name('shop.buy');
});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/dashboard/omset', [DashboardController::class, 'index'])
        ->name('dashboard.omset');

    Route::resource('/products', ProductController::class);
    Route::resource('/categories', CategoryController::class);
});