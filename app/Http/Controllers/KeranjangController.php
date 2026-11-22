<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class KeranjangController extends Controller
{
    public function keranjang()
    {
        $keranjang = session()->get('keranjang', []);
        $checkout = session()->get('checkout', []);

        return view('kasir.pesanan.keranjang', compact('keranjang', 'checkout'));
    }
    public function tambahKeranjang(Request $request)
    {
        // Validasi checkbox
        $request->validate([
            'menu' => 'required|array|min:1',
            'menu.*' => 'required|integer',
        ]);

        // Mengambil keranjang dari session
        $keranjang = session()->get('keranjang', []);

        // Melakukan perulangan setiap menu yang dipilih
        foreach ($request->menu as $id) {

            // Mencari menu berdasarkan ID
            $menu = Menu::where('status_menu', 'aktif')->findOrFail($id);

            $idMenu = $menu->getKey();

            // Memeriksa apakah menu sudah ada
            if (isset($keranjang[$idMenu])) {

                // Jika sudah ada, jumlah ditambah 1
                $keranjang[$idMenu]['jumlah']++;

            } else {

                // Jika belum ada, simpan menu baru
                $keranjang[$idMenu] = [
                    'id_menu' => $idMenu,
                    'nama_menu' => $menu->nama_menu,
                    'harga_jual' => $menu->harga_jual,
                    'jumlah' => 1,
                ];
            }
        }

                // Menyimpan keranjang ke session
        session()->put('keranjang', $keranjang);

        return redirect()->route('kasir.pesanan.keranjang')
            ->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }
        public function ubahJumlah(Request $request, $id)
    {
        // Mengambil keranjang dari session
        $keranjang = session()->get('keranjang', []);

        // Memastikan menu tersedia di keranjang
        if (!isset($keranjang[$id])) {
            return redirect()->route('kasir.pesanan.keranjang');
        }

        // Memeriksa aksi yang dikirim
        if ($request->aksi == 'tambah') {

            // Menambah jumlah
            $keranjang[$id]['jumlah']++;

        } elseif ($request->aksi == 'kurang') {

            // Mengurangi jumlah, minimal 1
            if ($keranjang[$id]['jumlah'] > 1) {
                $keranjang[$id]['jumlah']--;
            }
        }

        // Menyimpan perubahan
        session()->put('keranjang', $keranjang);

        return redirect()->route('kasir.pesanan.keranjang');
    }

    public function hapusKeranjang($id)
    {
        // Mengambil keranjang dari session
        $keranjang = session()->get('keranjang', []);

        // Menghapus menu berdasarkan ID
        unset($keranjang[$id]);

        // Menyimpan kembali keranjang
        session()->put('keranjang', $keranjang);

        return redirect()->route('kasir.pesanan.keranjang')
            ->with('success', 'Pesanan berhasil dihapus!');
    }



}
