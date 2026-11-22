
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - Kedai Kopi Senja</title>
    @vite(['resources/css/kasir.css', 'resources/js/app.js'])
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="brand">
            <h1>Kedai</h1>
            <h1>kopi senja</h1>
        </div>

        <div class="nav-center">
            <span class="nav-label">MENU UTAMA</span>
            <div class="nav-links">
                <a href="{{ route('pesanan.index') }}">Buat pesanan</a>
                <a href="{{ route('kasir.pesanan.kelola') }}" class="active">Pesanan</a>
                <a href="#">Keamanan akun</a>
            </div>
        </div>

        <div class="nav-right">
            <a href="#">Keluar</a>
        </div>
    </div>

    <!-- KONTEN -->
    <div class="body">

        <div class="header-text">
            <h1>Struk Pembayaran</h1>
            <h3>Rincian transaksi Kedai Kopi Senja.</h3>
        </div>

        <div class="bg-[#193B2D] rounded-xl">
            <div class="form p-6">

                <h1 class="text-3xl text-white font-bold mb-6">
                    Bukti Pembayaran
                </h1>

                <div class="bg-white rounded-xl shadow p-6 max-w-2xl mx-auto">

                    <!-- IDENTITAS KEDAI -->
                    <div class="text-center mb-6">
                        <h1 class="text-2xl font-bold">
                            Kedai Kopi Senja
                        </h1>

                        <p class="text-gray-500">
                            Bukti Pembayaran Pesanan
                        </p>
                    </div>

                    <hr class="border-dashed mb-6">

                    <!-- INFORMASI PESANAN -->
                    <h2 class="text-lg font-bold mb-4">
                        Informasi Pesanan
                    </h2>

                    <div class="space-y-2 mb-6">

                        <div class="flex justify-between">
                            <span>Nomor Pesanan</span>
                            <span class="font-semibold">
                                #{{ $pesanan['id_pesanan'] }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Nama Pemesan</span>
                            <span class="font-semibold">
                                {{ $pesanan['nama_pemesan'] }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Nomor Meja</span>
                            <span class="font-semibold">
                                {{ $pesanan['nomor_meja'] }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Tanggal</span>
                            <span class="font-semibold">
                                {{ $pesanan['created_at']->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Metode Pembayaran</span>
                            <span class="font-semibold">
                                {{ strtoupper($pesanan['metode_bayar']) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Status</span>
                            <span class="font-semibold">
                                {{ $pesanan['status'] }}
                            </span>
                        </div>

                    </div>

                    <hr class="border-dashed mb-6">

                    <!-- RINCIAN MENU -->
                    <h2 class="text-lg font-bold mb-4">
                        Rincian Pesanan
                    </h2>

                    <div class="flex justify-between font-bold mb-3">
                        <span class="flex-1">Menu</span>
                        <span class="w-16 text-center">Jumlah</span>
                        <span class="flex-1 text-right">Subtotal</span>
                    </div>

                    @forelse ($pesanan['detail_pesanan'] as $detail)

                        <div class="flex justify-between mb-3">

                            <span class="flex-1">
                                {{ $detail['menu']['nama_menu'] ?? 'Menu tidak ditemukan' }}
                            </span>

                            <span class="w-16 text-center">
                                {{ number_format($detail['jumlah'], 0, ',', '.') }}x
                            </span>

                            <span class="flex-1 text-right">
                                Rp{{ number_format($detail['subtotal'], 0, ',', '.') }}
                            </span>

                        </div>

                    @empty

                        <p class="text-gray-400">
                            Tidak ada rincian menu.
                        </p>

                    @endforelse

                    <hr class="my-4">

                    <!-- RINCIAN PEMBAYARAN -->
                    <h2 class="text-lg font-bold mb-4">
                        Rincian Pembayaran
                    </h2>

                    <div class="flex justify-between mb-3">
                        <span>Subtotal</span>
                        <span>
                            Rp{{ number_format($pesanan['subtotal'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between mb-3">
                        <span>Service Charge (5%)</span>
                        <span>
                            Rp{{ number_format($pesanan['biaya_layanan'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between mb-3">
                        <span>Pajak (10%)</span>
                        <span>
                            Rp{{ number_format($pesanan['pajak'], 0, ',', '.') }}
                        </span>
                    </div>

                    <hr class="my-4">

                    <!-- TOTAL -->
                    <div class="flex justify-between text-xl font-bold">
                        <span>Total Pembayaran</span>

                        <span class="text-green-700">
                            Rp{{ number_format($pesanan['total'], 0, ',', '.') }}
                        </span>
                    </div>


                </div>

                <!-- TOMBOL AKSI -->
                <div class="flex justify-between mt-6 aksi">

                    <a href="{{ route('kasir.pesanan.kelola') }}"
                       class="bg-gray-300 text-gray-900 px-5 py-3 rounded-lg hover:bg-gray-400">
                        Kembali
                    </a>

                    <button onclick="window.print()"
                        class="bg-[#D9F07E] text-black px-6 py-3 rounded-lg hover:bg-green-200">
                        Cetak Struk
                    </button>

                </div>

            </div>
        </div>

    </div>

</body>
</html>
