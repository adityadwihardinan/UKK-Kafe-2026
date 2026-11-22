<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use App\Models\Resep;
use App\Models\Bahan;
use Illuminate\Validation\ValidationException;

class KelolaPesananController extends Controller
{
    public function index(Request $request)
    {
        $daftarPesanan = Pesanan::with('detail_pesanan.menu')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('kasir.pesanan.kelola', compact('daftarPesanan'));
            // Memeriksa apakah kasir memasukkan kata pencarian
    //     if ($request->filled('cari')) {

    //         $cari = $request->cari;

    //         $query->where(function ($query) use ($cari) {

    //             // Mencari berdasarkan nama pemesan
    //             $query->where('nama_pemesan', 'like', "%{$cari}%");

    //             // Mencari berdasarkan ID pesanan jika input berupa angka
    //             if (is_numeric($cari)) {
    //                 $query->orWhere('id_pesanan', $cari);
    //             }

    //         });
    // }

    // Mengurutkan transaksi dari yang terbaru
    // $daftarPesanan = $query
    //     ->orderBy('created_at', 'desc')
    //     ->get()
    //     ->toArray();

    // return view('kasir.pesanan.kelola', compact('daftarPesanan'));

    }
    //     public function kelola()
    // {
    //         // Mengambil semua data pesanan
    //     $daftarPesanan = Pesanan::latest()->get();

    //     // Mengirim data ke halaman Blade
    //     return view('kasir.pesanan.kelola', compact('daftarPesanan'));
    // }

    public function ubahStatus($id)
    {
        // Tahap 1: Baru menjadi Proses
        $berhasil = Pesanan::where('id_pesanan', $id)
            ->where('status', 'baru')
            ->update([
                'status' => 'diproses'
            ]);

        // Jika belum berhasil, coba tahap 2
        if ($berhasil === 0) {

            // Tahap 2: Proses menjadi Selesai
            $berhasil = Pesanan::where('id_pesanan', $id)
                ->where('status', 'diproses')
                ->update([
                    'status' => 'selesai'
                ]);
        }

        // Jika tidak ada data yang berhasil diubah
        if ($berhasil === 0) {
            return back()->with('error', 'Status tidak dapat diubah. Periksa status pesanan.');
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
    public function batalkan($id)
    {
        $berhasil = DB::transaction(function () use ($id) {

            // 1. Mengambil pesanan dan mengunci datanya
            $pesanan = Pesanan::where('id_pesanan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Pembatalan hanya boleh untuk pesanan baru
            if ($pesanan->status !== 'baru') {
                return false;
            }

            // 3. Mengambil seluruh detail pesanan
            $daftarDetail = $pesanan->detail_pesanan()
                ->orderBy('id_menu')
                ->lockForUpdate()
                ->get();

            if ($daftarDetail->isEmpty()) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Detail pesanan tidak ditemukan.',
                ]);
            }

            // 4. Menghitung jumlah bahan yang harus dikembalikan
            $kebutuhanBahan = [];

            foreach ($daftarDetail as $detail) {

                $resepMenu = Resep::where('id_menu', $detail->id_menu)
                    ->orderBy('id_bahan')
                    ->lockForUpdate()
                    ->get();

                if ($resepMenu->isEmpty()) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Resep menu tidak ditemukan. Stok tidak dapat dikembalikan.',
                    ]);
                }

                foreach ($resepMenu as $resep) {

                    $idBahan = $resep->id_bahan;

                    $jumlahDikembalikan =
                        (float) $resep->takaran * (int) $detail->jumlah;

                    $kebutuhanBahan[$idBahan] =
                        ($kebutuhanBahan[$idBahan] ?? 0)
                        + $jumlahDikembalikan;
                }
            }

            // 5. Mengambil dan mengunci data bahan
            $daftarBahan = Bahan::whereIn(
                'id_bahan',
                array_keys($kebutuhanBahan)
            )
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            // 6. Mengembalikan stok bahan
            foreach ($kebutuhanBahan as $idBahan => $jumlah) {

                $bahan = $daftarBahan->get($idBahan);

                if (!$bahan) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Data bahan tidak ditemukan.',
                    ]);
                }

                $bahan->increment('stok', $jumlah);
            }

            // 7. Mengubah status pesanan menjadi dibatalkan
            $pesanan->update([
                'status' => 'dibatalkan',
            ]);

            return true;
        });

        if (!$berhasil) {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan karena statusnya bukan baru.'
            );
        }

        return back()->with(
            'success',
            'Pesanan berhasil dibatalkan dan stok bahan telah dikembalikan.'
        );
    }

}
