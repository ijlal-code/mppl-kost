<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\KostController;
use Illuminate\Support\Facades\Route;

// Halaman Publik & Pencarian Kost (Tanpa Login)
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/kost/detail/{kost}', [PublicController::class, 'show'])->name('kost.show.public');

// Halaman Dashboard & CRUD Kost (Harus Login)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [KostController::class, 'index'])->name('dashboard');
    Route::resource('kost', KostController::class)->except(['index', 'show']);
});

// Otomatis dari Laravel Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';