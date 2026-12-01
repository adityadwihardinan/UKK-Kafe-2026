
<?php

use App\Http\Controllers\PesananController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelolaPesananController;


Route::get('/Pesanan', [PesananController::class, 'index'])
    ->middleware('auth')
    ->name('pesanan.index');

Route::middleware(['auth'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        // Halaman daftar menu
        Route::get('/pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');

        // Keranjang
        Route::get('/keranjang', [KeranjangController::class, 'keranjang'])
            ->name('pesanan.keranjang');

        Route::post('/keranjang', [KeranjangController::class, 'tambahKeranjang'])
            ->name('pesanan.tambahKeranjang');

        Route::post('/keranjang/{id}/jumlah', [KeranjangController::class, 'ubahJumlah'])
            ->name('pesanan.ubahJumlah');

        Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapusKeranjang'])
            ->name('pesanan.hapusKeranjang');

        // Pembayaran
        Route::get('/pembayaran', [CheckoutController::class, 'pembayaran'])
            ->name('pesanan.pembayaran');

        Route::post('/checkout', [CheckoutController::class, 'checkout'])
            ->name('pesanan.checkout');

        // Simpan pesanan
        Route::post('/pesanan', [TransaksiController::class, 'store'])
            ->name('pesanan.store');

        // Struk
        Route::get('/transaksi/{id}/struk', [StrukController::class, 'struk'])
            ->name('pesanan.struk');
            
        Route::get('/kelola-pesanan', [KelolaPesananController::class, 'index'])
            ->middleware('auth')
            ->name('pesanan.kelola');

        Route::patch('/kelola-pesanan/{id}/status',[KelolaPesananController::class, 'ubahStatus'])
            ->middleware('auth')
            ->name('pesanan.status');

            // Membatalkan pesanan
        Route::patch('/pesanan/{id}/batal', [KelolaPesananController::class, 'batalkan'])
            ->middleware('auth')
            ->name('pesanan.batal');

    });
