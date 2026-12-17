
<?php

use App\Http\Controllers\AcaraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Auth\LoginController;

use Illuminate\Support\Facades\Route;


// Route Login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');


// Route Aplikasi
Route::middleware('auth')->group(function () {

    // Route Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Route Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    // Route Acara
    Route::resource('acara', AcaraController::class)->except(['show']);

    // Route Pesanan
    Route::resource('pesanan', PesananController::class)->except(['show']);

    // Route Menu
    Route::resource('menu', MenuController::class)->except(['show']);

    // Route Pembayaran
    Route::resource('pembayaran', PembayaranController::class)->except(['show']);

    // Route Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
