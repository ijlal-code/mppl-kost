<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ====================================================================
// 1. KATEGORI PEMILIK KOST (Harus Login)
// Diletakkan di paling atas agar route spesifik seperti /kost/create 
// tidak tertimpa oleh route dinamis /kost/{kost} milik Umum.
// ====================================================================
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard User (Pemilik Kost)
    Route::get('/dashboard', [KostController::class, 'index'])->name('dashboard');
    
    // Manajemen Kost Pemilik
    Route::get('/kost/create', [KostController::class, 'create'])->name('kost.create');
    Route::post('/kost', [KostController::class, 'store'])->name('kost.store');
    Route::get('/kost/{kost}/edit', [KostController::class, 'edit'])->name('kost.edit');
    Route::put('/kost/{kost}', [KostController::class, 'update'])->name('kost.update');
    Route::delete('/kost/{kost}', [KostController::class, 'destroy'])->name('kost.destroy');

    // Manajemen Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ====================================================================
// 2. KATEGORI KHUSUS SUPERADMIN
// ====================================================================
Route::middleware(['auth', 'superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/kost/{kost}/toggle-verify', [AdminController::class, 'toggleVerify'])->name('kost.toggle-verify');
    
    // ROUTE BARU: Untuk aksi penolakan verifikasi
    Route::patch('/kost/{kost}/reject-verify', [AdminController::class, 'rejectVerify'])->name('kost.reject-verify');
    
    // Manajemen Semua Kost
    Route::get('/kosts', [AdminController::class, 'allKosts'])->name('kosts.index');
    Route::get('/kosts/{kost}/edit', [AdminController::class, 'editKost'])->name('kosts.edit');
    Route::put('/kosts/{kost}', [AdminController::class, 'updateKost'])->name('kosts.update');
    Route::delete('/kosts/{kost}', [AdminController::class, 'destroyKost'])->name('kosts.destroy');
    
    // Manajemen Users
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/users/{user}/kosts', [AdminController::class, 'userKosts'])->name('user.kosts');
});

// ====================================================================
// 3. KATEGORI UMUM / MAHASISWA UNSULBAR (Tanpa Login)
// Route dinamis /kost/{kost} harus diletakkan di bawah setelah 
// semua route berawalan /kost/... (seperti /kost/create) dideklarasikan.
// ====================================================================
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/kost/{kost}', [PublicController::class, 'show'])->name('kost.show');

// Route Bawaan Laravel Breeze
require __DIR__.'/auth.php';