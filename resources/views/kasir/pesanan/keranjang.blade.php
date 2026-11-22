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
                    <a href="#" class="active" >Buat pesanan</a>
                    <a href="#" >Pesanan</a>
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
            <div class="bg-[#193B2D] rounded-xl">
                <div class="form p-6">

                    <h1 class="text-3xl text-white font-bold mb-6">
                        Keranjang Pesanan
                    </h1>

                    {{-- Pesan error --}}
                    @if ($errors->any())
                        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    {{-- Pesan berhasil --}}
                    @if (session('success'))
                        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- FORM INFORMASI PEMESAN --}}
                    <form id="formPesanan"
                        action="{{ route('kasir.pesanan.checkout') }}"
                        method="POST"
                        class="mb-6">

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            {{-- Nama Pemesan --}}
                            <div>
                                <label class="block text-white mb-2">
                                    Nama Pemesan
                                </label>

                                <input
                                    type="text"
                                    name="nama_pemesan"
                                    value="{{ old('nama_pemesan') }}"
                                    placeholder="Masukkan nama pemesan"
                                    maxlength="100"
                                    required
                                    class="w-full p-3 rounded-lg text-black bg-white"
                                >
                            </div>

                            {{-- Nomor Meja --}}
                            <div>
                                <label class="block text-white mb-2">
                                    Nomor Meja
                                </label>

                                <select
                                    name="nomor_meja"
                                    required
                                    class="w-full p-3 rounded-lg text-black bg-white"
                                >
                                    <option value="">Pilih Meja</option>

                                    @foreach (range(1, 10) as $meja)
                                        <option
                                            value="{{ $meja }}"
                                            @selected(old('nomor_meja') == $meja)
                                        >
                                            Meja {{ old('nomor_meja') == $meja ? old('nomor_meja') : $meja }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Metode Pembayaran --}}
                            <div>
                                <label class="block text-white mb-2">
                                    Metode Pembayaran
                                </label>

                                <select
                                    name="metode_bayar"
                                    required
                                    class="w-full p-3 rounded-lg text-black bg-white"
                                >
                                    <option value="">Pilih Pembayaran</option>

                                    <option value="tunai"
                                        @selected(old('metode_bayar') == 'tunai')>
                                        Tunai
                                    </option>

                                    <option value="qris"
                                        @selected(old('metode_bayar') == 'qris')>
                                        QRIS
                                    </option>
                                </select>
                            </div>

                        </div>
                    </form>


                        <!-- ------------------------Grid Daftar Menu------------------ -->
                        <div class="card mx-5">
                            @forelse ($keranjang as $menu)

                                <div class="menu-item">

                                    <div class="menu-header">
                                        <span class="menu-code">
                                            MENU / {{ $loop->iteration }}
                                        </span>
                                    </div>

                                    <h4>{{ $menu['nama_menu'] }}</h4>

                                    <p>
                                        Rp{{ number_format($menu['harga_jual'], 0, ',', '.') }}
                                    </p>

                                    <p>
                                        Jumlah: {{ $menu['jumlah'] }}
                                    </p>

                                    <p>
                                        Subtotal:
                                        Rp{{ number_format($menu['harga_jual'] * $menu['jumlah'], 0, ',', '.') }}
                                    </p>
                                    <div class="flex gap-2 mt-3">

                                    {{-- Kurang --}}
                                    <form action="{{ route('kasir.pesanan.ubahJumlah', $menu['id_menu']) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="aksi" value="kurang">
                                        <button type="submit" class="bg-gray-500 text-white px-3 py-1 rounded">-</button>
                                    </form>

                                    {{-- Tambah --}}
                                    <form action="{{ route('kasir.pesanan.ubahJumlah', $menu['id_menu']) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="aksi" value="tambah">
                                        <button type="submit" class="bg-green-700 text-white px-3 py-1 rounded">+</button>
                                    </form>

                                    {{-- Hapus --}}
                                    <form action="{{ route('kasir.pesanan.hapusKeranjang', $menu['id_menu']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 text-white px-4 py-1 rounded">Hapus</button>
                                    </form>

                                </div>

                                </div>

                            @empty

                                <p class="text-gray-400">Belum ada pesanan.</p>

                            @endforelse
                        </div>
                    

                

                    <a href="{{ route('kasir.pesanan.index') }}"
                    class="inline-block mt-6 bg-green-700 text-white px-5 py-2 rounded-lg">
                        Kembali ke Daftar Menu
                    </a>
                </div>
            </div> 

        
            <button
                type="submit"
                form="formPesanan"
                class="inline-block bg-[#D9F07E] ml-233 text-black px-6 py-3 rounded-lg mt-4 hover:bg-green-200"
            >
                Konfirmasi pesan
            </button>
        </div>

    </body>
    </html>