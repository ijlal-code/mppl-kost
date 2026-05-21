<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Hak Akses Publik (Semua Role & Guest)
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/kost/{kost}', [PublicController::class, 'show'])->name('kost.show');

// Hak Akses Terotentikasi (Harus Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Manajemen Profil Akun Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Khusus Role Pemilik Kost yang Bisa Mengakses CRUD Kost User
    Route::middleware(\App\Http\Middleware\CheckPemilikKost::class)->group(function () {
        Route::get('/dashboard', [KostController::class, 'index'])->name('dashboard');
        Route::get('/kost/create', [KostController::class, 'create'])->name('kost.create');
        Route::post('/kost', [KostController::class, 'store'])->name('kost.store');
        Route::get('/kost/{kost}/edit', [KostController::class, 'edit'])->name('kost.edit');
        Route::put('/kost/{kost}', [KostController::class, 'update'])->name('kost.update');
        Route::delete('/kost/{kost}', [KostController::class, 'destroy'])->name('kost.destroy');
    });
});

// Grup Khusus Superadmin
Route::middleware(['auth', 'superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/kost/{kost}/toggle-verify', [AdminController::class, 'toggleVerify'])->name('kost.toggle-verify');
    
    // CRUD Kost oleh Admin
    Route::get('/kosts', [AdminController::class, 'allKosts'])->name('kosts.index');
    Route::get('/kosts/{kost}/edit', [AdminController::class, 'editKost'])->name('kosts.edit');
    Route::put('/kosts/{kost}', [AdminController::class, 'updateKost'])->name('kosts.update');
    Route::delete('/kosts/{kost}', [AdminController::class, 'destroyKost'])->name('kosts.destroy');
    
    // Manajemen User oleh Admin
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/users/{user}/kosts', [AdminController::class, 'userKosts'])->name('user.kosts');
});

require __DIR__.'/auth.php';