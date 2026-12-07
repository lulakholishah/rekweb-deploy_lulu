<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductClientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::resource('mahasiswa', MahasiswaController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
});

Route::middleware('auth')->group(function () {

    // Products (Role Admin) - diletakkan sebelum route {id}
    Route::middleware('role:admin')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // Products umum (semua user login)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
});

// Web Client yang mengonsumsi REST API (Pertemuan 11)
Route::prefix('client/products')
    ->name('client.products.')
    ->group(function () {
        Route::get('/', [ProductClientController::class, 'index'])->name('index');
        Route::get('/create', [ProductClientController::class, 'create'])->name('create');
        Route::post('/', [ProductClientController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProductClientController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductClientController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductClientController::class, 'destroy'])->name('destroy');
    });

require __DIR__.'/auth.php';