<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index']);

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/admin-test', function () {
        return 'Admin Only';
    })->middleware('role:admin');

    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])
        ->name('cart.remove');                                                          
});

Route::middleware(['auth'])
    ->prefix('dashboard')
    ->group(function () {

    Route::get('/', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::resource('products', ProductController::class);

});

require __DIR__.'/auth.php';