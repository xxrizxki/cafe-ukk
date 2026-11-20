<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SupplierController;

// Halaman utama
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Semua halaman setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Ganti password akun staf (Kasir dan Manajer)
    Route::get('/akun/password', [AkunController::class, 'formGantiPassword'])
        ->name('akun.password');

    Route::put('/akun/password', [AkunController::class, 'gantiPassword'])
        ->name('akun.password.update');

    // Menu bisa dilihat manajer dan kasir
    Route::get('/menu', [MenuController::class, 'index'])
        ->name('menu.index');

    // Fitur khusus kasir
    Route::middleware('role:kasir')->group(function () {

        Route::resource('pesanan', PesananController::class)->only([
            'index',
            'create',
            'store',
        ]);

        Route::get('/pesanan/{pesanan}', [
            PesananController::class,
            'show',
        ])->name('pesanan.show');

        Route::patch('/pesanan/{pesanan}/status', [
            PesananController::class,
            'updateStatus',
        ])->name('pesanan.status');

        Route::patch('/pesanan/{pesanan}/batal', [
            PesananController::class,
            'cancel',
        ])->name('pesanan.cancel');
    });

    // Fitur khusus manajer
    Route::middleware('role:manajer')->group(function () {

        // Manajemen bahan
        Route::resource('bahan', BahanController::class)->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy',
        ]);

        // Manajemen menu
        Route::resource('menu', MenuController::class)->only([
            'create',
            'store',
            'edit',
            'update',
        ]);

        // Manajemen resep
        Route::get('/resep', [ResepController::class, 'index'])
            ->name('resep.index');

        Route::get('/resep/{menu}', [ResepController::class, 'show'])
            ->name('resep.show');

        Route::post('/resep/{menu}', [ResepController::class, 'store'])
            ->name('resep.store');

        Route::put('/resep/{menu}/{resep}', [ResepController::class, 'update'])
            ->name('resep.update');

        Route::delete('/resep/{menu}/{resep}', [ResepController::class, 'destroy'])
            ->name('resep.destroy');

        // Stok masuk
        Route::resource('stok-masuk', StokMasukController::class)->only([
            'index',
            'create',
            'store',
        ]);

        // Sinkronisasi harga Supplier
        Route::post('/supplier/sinkronkan-harga', [
            SupplierController::class,
            'sinkronkanHarga',
        ])->name('supplier.sinkronkan-harga');

        // Laporan HPP dan margin
        Route::get('/laporan/margin-menu', [
            LaporanController::class,
            'marginMenu',
        ])->name('laporan.margin-menu');

        // Laporan penjualan per menu
        Route::get('/laporan/penjualan-menu', [
            LaporanController::class,
            'penjualanMenu',
        ])->name('laporan.penjualan-menu');

        // Laporan stok menipis
        Route::get('/laporan/stok-menipis', [
            LaporanController::class,
            'stokMenipis',
        ])->name('laporan.stok-menipis');
    });
});
