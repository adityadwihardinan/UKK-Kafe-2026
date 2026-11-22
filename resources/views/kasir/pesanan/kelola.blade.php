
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
                <a href="{{ route('kasir.pesanan.index') }}">Buat pesanan</a>
                <a href="{{ route('kasir.pesanan.kelola') }}" class="active">Pesanan</a>
                <a href="#">Keamanan akun</a>
            </div>
        </div>

        <div class="nav-right">
            <a href="#">Keluar</a>
        </div>
    </div>

    <div class="body">

        <div class="header-text">
            <h1>Lihat pesanan</h1>
            <h3>Pilih pesanan, catat pesanan, ubah status pesanan.</h3>
        </div>

        <div class="bg-card bg-[#193B2D] rounded-xl">

            <!-- Pencarian -->
        <!-- <div class="filter-section">

            <form action="{{ route('kasir.pesanan.kelola') }}" method="GET">

                <label for="cari" class="text-white">CARI TRANSAKSI</label>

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

            <div class="">

                <h1 class="text-white text-2xl font-bold mb-6">
                    Kelola Pesanan
                </h1>

                <div class="overflow-x-auto bg-white rounded-xl shadow">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-4">No</th>
                                <th class="p-4">ID Pesanan</th>
                                <th class="p-4">Pemesan</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4">Meja</th>
                                <th class="p-4">Daftar Menu</th>
                                <th class="p-4">Pembayaran</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center" colspan="2">Aksi</th>
                                
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($daftarPesanan as $pesanan)

                                <tr class="border-t">

                                    <!-- Nomor -->
                                    <td class="p-4 border-r">
                                        {{ $loop->iteration }}.
                                    </td>

                                    <!-- ID Pesanan -->
                                    <td class="p-4 font-semibold">
                                        {{ $pesanan['id_pesanan'] }}
                                    </td>

                                    <!-- Nama Pemesan -->
                                    <td class="p-4">
                                        {{ $pesanan['nama_pemesan'] }}
                                    </td>

                                    <!-- Tanggal -->
                                    <td class="p-4">
                                        {{ \Carbon\Carbon::parse($pesanan['created_at'])->format('d/m/Y H:i') }}
                                    </td>

                                    <!-- Nomor Meja -->
                                    <td class="p-4">
                                        {{ $pesanan['nomor_meja'] }}
                                    </td>

                                    <!-- Daftar Menu -->
                                    <td class="p-4">
                                        @foreach ($pesanan['detail_pesanan'] as $detail)

                                            <div>
                                                {{ $detail['menu']['nama_menu'] ?? 'Menu tidak ditemukan' }}
                                                ({{ number_format($detail['jumlah'], 0, ',', '.') }})
                                            </div>

                                        @endforeach
                                    </td>

                                    <!-- Metode Pembayaran -->
                                    <td class="p-4">
                                        {{ $pesanan['metode_bayar'] }}
                                    </td>

                                    <!-- Status -->
                                    <td class="p-4" >

                                        @if ($pesanan['status'] === 'baru')

                                            <form
                                                action="{{ route('kasir.pesanan.status', $pesanan['id_pesanan']) }}"
                                                method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="bg-red-500 font-bold py-2 px-5 rounded-xl">
                                                    Baru
                                                </button>

                                            </form>

                                        @elseif ($pesanan['status'] === 'diproses')

                                            <form
                                                action="{{ route('kasir.pesanan.status', $pesanan['id_pesanan']) }}"
                                                method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="bg-yellow-400 font-bold py-2 px-5 rounded-xl">
                                                    Di proses
                                                </button>

                                            </form>

                                        @elseif ($pesanan['status'] === 'selesai')

                                            <span class="bg-green-500 font-bold py-2 px-2 rounded-xl"> Selesai</span>

                                        @elseif ($pesanan['status'] === 'dibatalkan')

                                            <span class="bg-red-500 font-bold py-2 px-2 rounded-xl">Di batalkan</span>




                                        @else

                                            <span>
                                                Status tidak dikenal: {{ $pesanan['status'] }}
                                            </span>

                                        @endif

                                    </td>

                                    <!-- Aksi -->
                                    <td class="p-4 flex text-center" >
                                        <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('kasir.pesanan.struk', $pesanan['id_pesanan']) }}"
                                            class="text-blue-600 hover:underline">
                                            Lihat Struk
                                        </a>

                                        @if ($pesanan['status'] === 'baru')
                                            <form action="{{ route('kasir.pesanan.batal', $pesanan['id_pesanan']) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="bg-red-500 text-white px py- rounded">
                                                    Batalkan Pesanan
                                                </button>
                                            </form>

                                        @endif
                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="p-6 text-center text-gray-500">
                                        Belum ada pesanan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
