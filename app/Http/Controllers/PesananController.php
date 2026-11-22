<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Detail_pesanan;
use Illuminate\Support\Facades\DB;
use App\Models\Resep;
use App\Models\Bahan;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(){
        $daftarMenu = Menu::where('status_menu', 'aktif')
            ->orderBy('nama_menu', 'asc')
            ->get();
        
        // Mengirim data ke blade index
        return view('kasir.pesanan.index', compact('daftarMenu') );
    }
    
   

}
