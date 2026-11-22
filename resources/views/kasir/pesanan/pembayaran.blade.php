<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Kedai Kopi Senja</title>
    @vite(['resources/css/kasir.css', 'resources/js/app.js'])
</head>
<body>

    <div class="navbar">
        <div class="brand">
            <h1>Kedai</h1>
            <h1>kopi senja</h1>
        </div>

        <div class="nav-center">
            <span class="nav-label">MENU UTAMA</span>
            <div class="nav-links">
                <a href="#" >Buat pesanan</a>
                <a href="#" class="active">Pesanan</a>
                <a href="#">Keamanan akun</a>
            </div>
        </div>

        <div class="nav-right">
            <a href="#">Keluar</a>
        </div>
    </div>

    <div class="body">
        <div class="header-text">
            <h1>Buat pesanan</h1>
            <h3>Pilih menu, catat pesanan, lalu selesaikan pembayaran.</h3>
        </div>
        
        <div class="bg-[#193B2D] rounded-xl ">
            <div class="form p-6 ">
                <h1 class="text-3xl text-white font-bold">Simpan Pesanan </h1>
                <p class="text-gray-500 mb-6">
                    Periksa kembali pesanan sebelum melakukan pembayaran.
                </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-lg font-bold mb-4">
                Ringkasan Pesanan
            </h2>
            <div class="mb-6">
                <p>Pemesan: {{ $checkout['nama_pemesan'] }}</p>
                <p>Nomor meja: {{ $checkout['nomor_meja'] }}</p>
                <p>Metode pembayaran: {{ strtoupper($checkout['metode_bayar']) }}</p>
            </div>

            <!-- RINCIAN PEMBAYARAN -->
            <div class="mb-8">

                <h2 class="text-2xl font-bold mb-4">
                    Rincian Pembayaran
                </h2>
                <div>
            
                    <!-- Grid Daftar Menu -->
                     <div class="flex justify-between mb-3">

                        <span >
                            <h2 class="text-lg font-bold mb-4">
                                Menu
                            </h2>
                        </span>
                        <span>
                            <h2 class="text-lg font-bold mb-4">
                                Jumlah
                            </h2>
                        </span>
                        <span>
                            <h2 class="text-lg font-bold mb-4">
                                Harga
                            </h2>
                        </span>

                     </div>
  
                    
                        @forelse ($keranjang as $menu)
                     <div class="flex justify-between mb-3 text-center">
                        <span class="flex-1 text-left"> 
                            {{ $menu['nama_menu'] }}</span>
                        <span class="flex-1 text-center">
                            {{ $menu['jumlah'] }}x
                        </span>
                        <span class="flex-1 text-right">
                            Rp{{ number_format($menu['harga_jual'], 0, ',', '.') }}
                        
                        </span>
                    </div>

                     

                        @empty

                            <p class="text-gray-400">Belum ada pesanan.</p>

                        @endforelse
                    

                </div>

                <hr class="my-4">

                <!-- Subtotal -->
                <div class="flex justify-between mb-3">
                    <span>Subtotal</span>

                    <span>
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <!-- Service Charge -->
                <div class="flex justify-between mb-3">
                    <span>Service Charge (5%)</span>

                    <span>
                        Rp{{ number_format($biayaLayanan, 0, ',', '.') }}
                    </span>
                </div>

                <!-- Pajak -->
                <div class="flex justify-between mb-3">
                    <span>Pajak (10%)</span>

                    <span>
                        Rp{{ number_format($pajak, 0, ',', '.') }}
                    </span>
                </div>

                <hr class="my-4">

                <!-- Total -->
                <div class="flex justify-between text-xl font-bold">
                    <span>Total Pembayaran</span>

                    <span class="text-green-700">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

            </div>

        </div>

        <div class="flex justify-between items-center mt-6">

            {{-- Tombol Kembali --}}
            <a href="{{ route('kasir.pesanan.keranjang') }}"
                class="bg-gray-300 text-gray-900 px-5 py-3 rounded-lg hover:bg-gray-400">
                Kembali ke Keranjang
            </a>

            {{-- Tombol Simpan --}}
            <form action="{{ route('kasir.pesanan.store') }}" method="POST">
                @csrf

                <button type="submit"
                    class="bg-[#D9F07E] text-black px-6  py-3 rounded-lg hover:bg-green-200">
                    Simpan Pesanan
                </button>
            </form>
        </div>

    </div>

</body>
</html>