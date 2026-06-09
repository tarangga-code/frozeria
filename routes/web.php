<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Dashboard (Halaman Utama)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// CRUD Barang
Route::resource('items', ItemController::class)->except(['index']);

// CRUD Kategori
Route::resource('categories', CategoryController::class);

// Halaman Bantuan
Route::get('/bantuan', function () {
    return view('bantuan');
})->name('bantuan');