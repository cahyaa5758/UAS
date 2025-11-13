<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminProductController; // Import Controller Admin

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Ganti route default Anda
Route::get('/', function () {
    // Arahkan pengunjung ke halaman login
    return redirect()->route('login');
});

// ============================================
// A. RUTE OTENTIKASI LARAVEL BREEZE & UMUM (Protected by 'auth')
// ============================================

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard User / Dashboard Default
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Pengaturan Profil (Breeze Defaults)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Custom Setting Page (Sesuai permintaan Anda)
    Route::get('/pengaturan-akun', function () {
        return view('profile.setting');
    })->name('profile.settings');
});


// ============================================
// B. RUTE PUBLIK (DAPAT DILIHAT OLEH SIAPA SAJA/GUEST & USER)
// ============================================

// Halaman Produk (Publik - Menggunakan ProductController)
Route::get('/produk', [ProductController::class, 'index'])->name('produk');

// Halaman Kontak (Publik/Umum)
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');


// ============================================
// C. RUTE ADMIN (DILINDUNGI MIDDLEWARE 'admin')
// ============================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // Ganti dengan view dashboard admin Anda
    })->name('dashboard');

    // Rute CRUD Produk (Menggunakan AdminProductController)
    // Resource akan menangani: index, create, store, show, edit, update, destroy
    Route::resource('products', AdminProductController::class); 
});


// Rute-rute autentikasi bawaan Laravel Breeze
require __DIR__.'/auth.php';