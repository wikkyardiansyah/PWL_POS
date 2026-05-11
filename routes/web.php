<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama / Dashboard
Route::get('/', [WelcomeController::class, 'index']);

// Kelompok rute untuk User (SUKSES)
Route::group(['prefix' => 'user'], function () {
    Route::get('/', [UserController::class, 'index']);
    Route::post('/list', [UserController::class, 'list']);

    // --- Rute Ajax (Sesuai Praktikum) ---
    Route::get('/create_ajax', [UserController::class, 'create_ajax']);
    Route::post('/store_ajax', [UserController::class, 'store_ajax']);
    Route::get('/{id}/show_ajax', [UserController::class, 'show_ajax']);
    Route::get('/{id}/edit_ajax', [UserController::class, 'edit_ajax']);
    Route::post('/{id}/update_ajax', [UserController::class, 'update_ajax']);
    Route::post('/{id}/delete_ajax', [UserController::class, 'delete_ajax']);
    // --- Rute Standar (Non-Ajax) ---
    Route::get('/create', [UserController::class, 'create']);
    Route::post('/', [UserController::class, 'store']);
    Route::get('/{id}', [UserController::class, 'show']);
    Route::get('/{id}/edit', [UserController::class, 'edit']);
    Route::put('/{id}', [UserController::class, 'update']);
    Route::delete('/{id}', [UserController::class, 'destroy']);
});

// Kelompok rute untuk Level
Route::group(['prefix' => 'level'], function () {
    Route::get('/', [LevelController::class, 'index']);
    Route::post('/list', [LevelController::class, 'listData']);

    // Rute AJAX Level
    Route::get('/create_ajax', [LevelController::class, 'create_ajax']);
    Route::post('/store_ajax', [LevelController::class, 'store_ajax']);
    Route::get('/{id}/show_ajax', [LevelController::class, 'show_ajax']);
    Route::get('/{id}/edit_ajax', [LevelController::class, 'edit_ajax']);
    Route::post('/{id}/update_ajax', [LevelController::class, 'update_ajax']);
    Route::get('/{id}/confirm_ajax', [LevelController::class, 'confirm_ajax']);
    Route::post('/{id}/delete_ajax', [LevelController::class, 'delete_ajax']);

    Route::get('/create', [LevelController::class, 'create']);
    Route::post('/', [LevelController::class, 'store']);
    Route::get('/{id}', [LevelController::class, 'show']);
    Route::get('/{id}/edit', [LevelController::class, 'edit']);
    Route::put('/{id}', [LevelController::class, 'update']);
    Route::delete('/{id}', [LevelController::class, 'destroy']);
});

// Kelompok rute untuk Kategori
Route::group(['prefix' => 'kategori'], function () {
    Route::get('/', [KategoriController::class, 'index']);
    Route::post('/list', [KategoriController::class, 'list']);

    // Rute AJAX Kategori
    Route::get('/create_ajax', [KategoriController::class, 'create_ajax']);
    Route::post('/store_ajax', [KategoriController::class, 'store_ajax']);
    Route::get('/{id}/show_ajax', [KategoriController::class, 'show_ajax']);
    Route::get('/{id}/edit_ajax', [KategoriController::class, 'edit_ajax']);
    Route::post('/{id}/update_ajax', [KategoriController::class, 'update_ajax']);
    Route::get('/{id}/confirm_ajax', [KategoriController::class, 'confirm_ajax']);
    Route::post('/{id}/delete_ajax', [KategoriController::class, 'delete_ajax']);

    Route::get('/create', [KategoriController::class, 'create']);
    Route::post('/', [KategoriController::class, 'store']);
    Route::get('/{id}', [KategoriController::class, 'show']);
    Route::get('/{id}/edit', [KategoriController::class, 'edit']);
    Route::put('/{id}', [KategoriController::class, 'update']);
    Route::delete('/{id}', [KategoriController::class, 'destroy']);
});

// Kelompok rute untuk Supplier
Route::group(['prefix' => 'supplier'], function () {
    Route::get('/', [SupplierController::class, 'index']);
    Route::post('/list', [SupplierController::class, 'list']);

    // Rute AJAX Supplier
    Route::get('/create_ajax', [SupplierController::class, 'create_ajax']);
    Route::post('/store_ajax', [SupplierController::class, 'store_ajax']);
    Route::get('/{id}/show_ajax', [SupplierController::class, 'show_ajax']);
    Route::get('/{id}/edit_ajax', [SupplierController::class, 'edit_ajax']);
    Route::post('/{id}/update_ajax', [SupplierController::class, 'update_ajax']);
    Route::get('/{id}/confirm_ajax', [SupplierController::class, 'confirm_ajax']);
    Route::post('/{id}/delete_ajax', [SupplierController::class, 'delete_ajax']);

    Route::get('/create', [SupplierController::class, 'create']);
    Route::post('/', [SupplierController::class, 'store']);
    Route::get('/{id}', [SupplierController::class, 'show']);
    Route::get('/{id}/edit', [SupplierController::class, 'edit']);
    Route::put('/{id}', [SupplierController::class, 'update']);
    Route::delete('/{id}', [SupplierController::class, 'destroy']);
});

// Kelompok rute untuk Barang
Route::group(['prefix' => 'barang'], function () {
    Route::get('/', [BarangController::class, 'index']);
    Route::post('/list', [BarangController::class, 'list']);

    // Rute AJAX Barang
    Route::get('/create_ajax', [BarangController::class, 'create_ajax']);
    Route::post('/store_ajax', [BarangController::class, 'store_ajax']);
    Route::get('/{id}/show_ajax', [BarangController::class, 'show_ajax']);
    Route::get('/{id}/edit_ajax', [BarangController::class, 'edit_ajax']);
    Route::post('/{id}/update_ajax', [BarangController::class, 'update_ajax']);
    Route::get('/{id}/confirm_ajax', [BarangController::class, 'confirm_ajax']);
    Route::post('/{id}/delete_ajax', [BarangController::class, 'delete_ajax']);

    Route::get('/create', [BarangController::class, 'create']);
    Route::post('/', [BarangController::class, 'store']);
    Route::get('/{id}', [BarangController::class, 'show']);
    Route::get('/{id}/edit', [BarangController::class, 'edit']);
    Route::put('/{id}', [BarangController::class, 'update']);
    Route::delete('/{id}', [BarangController::class, 'destroy']);
});
