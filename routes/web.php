<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Dashboard\ProductController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');    
});

Route::middleware(['auth'])->prefix('dashboard')->group(function () {

    Route::get('/', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::resource('products', ProductController::class);

});

Route::get('/admin-test', function () {
    return 'Admin Only';
})->middleware('role:admin');

Route::get('/', [HomeController::class, 'index']);

require __DIR__.'/auth.php';
