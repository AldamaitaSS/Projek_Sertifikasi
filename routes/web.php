<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\kategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return redirect('/dashboard');
});
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postlogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); 
    Route::delete('/dashboard/produk/{id}', [DashboardController::class, 'destroy'])->name('dashboard.produk.destroy');
    
    Route::group(['prefix' => 'kategori'], function () {
        Route::get('/', [KategoriController::class, 'index']);
        Route::get('/list', [KategoriController::class, 'list']);
        Route::get('/create_ajax', [KategoriController::class, 'create_ajax']);
        Route::post('/ajax', [KategoriController::class, 'store_ajax']);
        Route::get('/{id}/show_ajax', [KategoriController::class, 'show_ajax']);
        Route::get('/{id}/edit_ajax', [KategoriController::class, 'edit_ajax']);
        Route::put('/{id}/update_ajax', [KategoriController::class, 'update_ajax']);
        Route::get('/{id}/delete_ajax', [KategoriController::class, 'confirm_ajax']);
        Route::delete('/{id}/delete_ajax', [KategoriController::class, 'delete_ajax']);
    });

    Route::group(['prefix' => 'produk'], function () {
        Route::get('/', [ProdukController::class, 'index']);
        Route::post('/list', [ProdukController::class, 'list']);
        Route::get('/create_ajax', [ProdukController::class, 'create_ajax']);
        Route::post('/ajax', [ProdukController::class, 'store_ajax']);
        Route::get('/{id}/show_ajax', [ProdukController::class, 'show_ajax']);
        Route::get('/{id}/edit_ajax', [ProdukController::class, 'edit_ajax']);
        Route::put('/{id}/update_ajax', [ProdukController::class, 'update_ajax']);
        Route::get('/{id}/delete_ajax', [ProdukController::class, 'confirm_ajax']);
        Route::delete('/{id}/delete_ajax', [ProdukController::class, 'delete_ajax']);
    });

    Route::view('/bantuan', 'bantu.index');
});

