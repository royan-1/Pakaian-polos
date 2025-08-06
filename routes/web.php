<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Semua route aplikasi web berada di sini. Kita menggunakan grouping dan
| middleware agar lebih rapi dan aman.
|--------------------------------------------------------------------------
*/

// Halaman awal diarahkan ke daftar produk
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Dashboard (hanya untuk user login & verified)
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Group route yang hanya bisa diakses jika user sudah login
Route::middleware('auth')->group(function () {

    // -------------------------
    // Profil User
    // -------------------------
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // -------------------------
    // Manajemen Kategori
    // -------------------------
    Route::resource('categories', CategoryController::class)
        ->names([
            'index' => 'categories.index',
            'create' => 'categories.create',
            'store' => 'categories.store',
            'edit' => 'categories.edit',
            'update' => 'categories.update',
            'destroy' => 'categories.destroy'
        ]);

    // -------------------------
    // Manajemen Produk
    // -------------------------
    Route::resource('products', ProductController::class)
        ->names([
            'index' => 'products.index',
            'create' => 'products.create',
            'store' => 'products.store',
            'edit' => 'products.edit',
            'update' => 'products.update',
            'destroy' => 'products.destroy'
        ]);
});

// Auth routes bawaan Laravel Breeze / Jetstream
require __DIR__.'/auth.php';
