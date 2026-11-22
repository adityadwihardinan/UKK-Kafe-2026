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
                <a href="#" class="active">Buat pesanan</a>
                <a href="{{ route('kasir.pesanan.kelola') }}">Pesanan</a>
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
        
        <div class="bg-card bg-[#193B2D]">
                 <!-- Tombol Pesan di pojok kanan bawah -->
            <form action="{{ route('kasir.pesanan.tambahKeranjang', 0) }}"
                method="POST">

                 @csrf

            <!-- Pencarian -->
            <!-- <div class="filter-section mb-5 ">

                <form action="{{ route('kasir.pesanan.kelola') }}" method="GET">

                    <label for="cari" class="text-white">CARI MENU</label>

                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        placeholder="Cari nama pemesan atau ID pesanan..."
                        value="{{ request('cari') }}"
                    >

                    <button type="submit" class=" bg-white font-black px-5 py-2 rounded-xl">
                        Cari
                    </button>

                </form>

            </div> -->
            

            <!-- Grid Daftar Menu -->
            <div class="card">
                @foreach ($daftarMenu as $menu)
                    <div class="menu-item">
                        <div class="menu-header">
                            <span class="menu-code">MENU / {{ $loop->iteration }}</span>
                            <input type="checkbox" name="menu[]" value="{{ $menu->getKey() }}">
                        </div>

                        <h4>{{ $menu->nama_menu }}</h4>
                        <h6>{{ $menu->status_menu }}</h6>
                        
                        <p>
                            Rp{{ number_format($menu->harga_jual, 0, ',', '.') }}
                        </p>
                    </div>

                @endforeach
            </div>


                        <button type="submit" 
                            class="bg-green-700 text-white mt-5 ml-245 px-4 py-2 rounded-lg">
                            Pesan
                        </button>

                    </form>
        </div>



    </div>

</body>
</html>