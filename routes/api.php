<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;     
use App\Http\Controllers\Api\WishlistController; 
use App\Http\Controllers\Api\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==========================
// 1. AUTHENTICATION (Public)
// ==========================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ==========================
// 2. PUBLIC DATA (Read Only)
// ==========================
// Mengambil semua kategori
Route::get('/categories', [ProductController::class, 'getCategories']);

// Mengambil semua produk
Route::get('/products', [ProductController::class, 'getProducts']);

// Mengambil produk berdasarkan kategori (Fitur Baru)
Route::get('/products/category/{id}', [ProductController::class, 'getByCategory']);

// ==========================
// 3. PROTECTED ROUTES (Butuh Login)
// ==========================
Route::middleware('auth:sanctum')->group(function () {
    
    // --- USER INFO & LOGOUT ---
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    // --- PROFILE (BARU) ---
    Route::post('/profile/update', [ProfileController::class, 'update']);

    // --- SHOPPING CART (CRUD) ---
    Route::get('/cart', [CartController::class, 'index']);             // Lihat isi keranjang
    Route::post('/cart', [CartController::class, 'store']);            // Tambah ke keranjang
    Route::post('/cart/update/{id}', [CartController::class, 'updateQuantity']); // Update jumlah (+/-)
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);   // Hapus item dari keranjang

    // --- WISHLIST (CRUD) ---
    Route::get('/wishlist', [WishlistController::class, 'index']);     // Lihat wishlist
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle']); // Tambah/Hapus dari wishlist

});