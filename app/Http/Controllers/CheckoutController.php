<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{  
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'nama_pemesan' => 'required|string|max:100',
            'nomor_meja' => 'required|integer|min:1|max:10',
            'metode_bayar' => 'required|in:tunai,qris',
        ]);

        if (empty(session()->get('keranjang', []))) {
            return redirect()->route('kasir.pesanan.keranjang')
                ->withErrors(['keranjang' => 'Keranjang masih kosong!']);
        }

        session()->put('checkout', $data);

        return redirect()->route('kasir.pesanan.pembayaran');
    }

    public function pembayaran()
    {
        // Mengambil keranjang dari session
        $keranjang = session()->get('keranjang', []);
        $checkout = session()->get('checkout');

        // Cegah pembayaran jika keranjang atau data pemesan kosong
        if (empty($keranjang) || empty($checkout)) {
            return redirect()->route('kasir.pesanan.keranjang')
                ->with('error', 'Lengkapi data pesanan sebelum melanjutkan pembayaran.');
        }

        // Menghitung subtotal
        $subtotal = 0;

        foreach ($keranjang as $item) {
            $subtotal += $item['harga_jual'] * $item['jumlah'];
        }

        // Service charge 5% dari subtotal
        $biayaLayanan = $subtotal * 0.05;

        // Pajak 10% dari subtotal + service charge
        $pajak = ($subtotal + $biayaLayanan) * 0.10;

        // Total pembayaran
        $total = $subtotal + $biayaLayanan + $pajak;

        return view('kasir.pesanan.pembayaran', compact(
            'keranjang',
            'checkout',
            'subtotal',
            'biayaLayanan',
            'pajak',
            'total'
        ));
    }

}
