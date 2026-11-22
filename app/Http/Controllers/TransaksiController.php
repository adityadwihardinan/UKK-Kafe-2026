<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\Resep;
use App\Models\Bahan;
use App\Models\Detail_pesanan;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    
    public function store(Request $request)
    {
        $data = $request->session()->get('checkout');

        if (!is_array($data)) {
            return redirect()->route('kasir.pesanan.keranjang')
                ->withErrors(['checkout' => 'Data pesanan tidak ditemukan. Silakan ulangi proses pesanan.']);
        }

        // 2. Mengambil keranjang dari session
        $keranjang = session()->get('keranjang', []);

        // 3. Memastikan keranjang tidak kosong
        if (empty($keranjang)) {
            return back()->withErrors([
                'keranjang' => 'Keranjang masih kosong!',
            ]);
        }

        // 4. Menyimpan pesanan dalam database
        $idUser = $request->user()->getAuthIdentifier();

        $pesanan = DB::transaction(function () use ($data, $keranjang, $idUser) {

            $subtotal = 0;
            $kebutuhanBahan = [];

            // Mengambil data menu terbaru dari database
            $daftarMenu = Menu::whereIn('id_menu', array_keys($keranjang))
                ->orderBy('id_menu')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_menu');

            // Menghitung subtotal dan kebutuhan bahan
            foreach ($keranjang as $idMenu => $item) {

                $menu = $daftarMenu->get($idMenu);

                if (!$menu || $menu->status_menu !== 'aktif') {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Ada menu yang tidak tersedia.',
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                if ($jumlah < 1) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Jumlah menu tidak valid.',
                    ]);
                }

                // Mengambil resep menu
                $resepMenu = Resep::where('id_menu', $idMenu)
                    ->orderBy('id_bahan')
                    ->lockForUpdate()
                    ->get();

                if ($resepMenu->isEmpty()) {
                    throw ValidationException::withMessages([
                        'keranjang' => "Resep {$menu->nama_menu} belum tersedia.",
                    ]);
                }

                // Menghitung subtotal berdasarkan harga database
                $subtotal += (float) $menu->harga_jual * $jumlah;

                // Menghitung kebutuhan bahan berdasarkan resep
                foreach ($resepMenu as $resep) {

                    if ((float) $resep->takaran <= 0) {
                        throw ValidationException::withMessages([
                            'keranjang' => 'Takaran resep tidak valid.',
                        ]);
                    }

                    $idBahan = $resep->id_bahan;

                    $kebutuhanBahan[$idBahan] =
                        ($kebutuhanBahan[$idBahan] ?? 0)
                        + ((float) $resep->takaran * $jumlah);
                }
            }

            // 5. Mengambil dan memeriksa stok bahan
            $daftarBahan = Bahan::whereIn(
                'id_bahan',
                array_keys($kebutuhanBahan)
            )
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            foreach ($kebutuhanBahan as $idBahan => $jumlahPakai) {

                $bahan = $daftarBahan->get($idBahan);

                if (!$bahan || (float) $bahan->stok < $jumlahPakai) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Stok bahan '
                            . ($bahan?->nama_bahan ?? 'tidak ditemukan')
                            . ' tidak mencukupi.',
                    ]);
                }
            }

            // 6. Menghitung service charge, pajak, dan total
            $subtotal = round($subtotal, 2);

            $serviceCharge = round($subtotal * 0.05, 2);

            $pajak = round(($subtotal + $serviceCharge) * 0.10, 2);

            $total = $subtotal + $serviceCharge + $pajak;

            // 7. Menyimpan data utama pesanan
            $pesanan = Pesanan::create([
                'nama_pemesan' => $data['nama_pemesan'],
                'id_user' => $idUser,
                'nomor_meja' => $data['nomor_meja'],
                'metode_bayar' => $data['metode_bayar'],
                'status' => 'baru',
                'subtotal' => $subtotal,
                'biaya_layanan' => $serviceCharge,
                'pajak' => $pajak,
                'total' => $total,
            ]);

            // 8. Menyimpan detail setiap menu yang dipesan
            foreach ($keranjang as $idMenu => $item) {

                $menu = $daftarMenu->get($idMenu);
                $jumlah = (int) $item['jumlah'];

                Detail_pesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu' => $menu->id_menu,
                    'jumlah' => $jumlah,
                    'harda_jual' => $menu->harga_jual,
                    'subtotal' => $menu->harga_jual * $jumlah,
                ]);
            }

            // 9. Mengurangi stok bahan sesuai resep
            foreach ($kebutuhanBahan as $idBahan => $jumlahPakai) {
                $daftarBahan->get($idBahan)->decrement('stok', $jumlahPakai);
            }

            return $pesanan;
        });

        // 10. Mengosongkan keranjang setelah berhasil
        session()->forget(['keranjang', 'checkout']);

        return redirect()
            ->route('kasir.pesanan.struk', $pesanan->id_pesanan)
            ->with('success', 'Pesanan berhasil disimpan!');
    }

}
