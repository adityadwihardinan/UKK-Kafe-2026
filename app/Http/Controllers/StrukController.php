<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class StrukController extends Controller
{
    public function struk($id)
    {
        $pesanan = Pesanan::with('detail_pesanan.menu')
            ->findOrFail($id);

        return view('kasir.pesanan.struk', compact('pesanan'));
    }
}
