<?php
use App\http\controllers\UserController;
use App\http\controllers\BarangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/actionLogin', [AuthController::class, 'actionLogin'])->name('actionLogin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/user', [UserController::class ,'index'])->name('user.index');
    Route::get('/user/tambah', [UserController::class ,'create'])->name('user.create');
    Route::post('/user/simpan', [UserController::class ,'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class ,'edit'])->name('user.edit');
    Route::post('/user/{id}/update', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}/delete', [UserController::class ,'destroy'])->name('user.destroy');

    Route::get('/barang', [BarangController::class ,'index'])->name('barang.index');
    Route::get('/barang/tambah', [BarangController::class ,'create'])->name('barang.create');
    Route::post('/barang/simpan', [BarangController::class ,'store'])->name('barang.store');
    Route::get('/barang/{id}/edit', [BarangController::class ,'edit'])->name('barang.edit');
    Route::put('/barang/{id}/update', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}/delete', [BarangController::class ,'destroy'])->name('barang.destroy');


    Route::get('/penjualan', [PenjualanController::class ,'index'])->name('penjualan.index');
    Route::get('/penjualan/tambah', [PenjualanController::class ,'create'])->name('penjualan.create');
    Route::post('/penjualan/simpan', [PenjualanController::class ,'store'])->name('penjualan.store');
    Route::get('/penjualan/{id}/edit', [PenjualanController::class ,'edit'])->name('penjualan.edit');
    Route::put('/penjualan/{id}/update', [PenjualanController::class, 'update'])->name('penjualan.update');
    Route::delete('/penjualan/{id}/delete', [PenjualanController::class ,'destroy'])->name('penjualan.destroy');
    Route::get('/penjualan/{id}/print', [PenjualanController::class ,'print'])->name('penjualan.print');
});
