<x-filament-panels::page>
    <x-filament::section>
        <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
            Harga dan tanggal di bawah ini berasal dari pembaruan supplier terakhir. Jika API tidak dapat dihubungi,
            harga tersimpan tetap digunakan.
        </p>

        <div class="overflow-x-auto">
            <table class="w-full text-start text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10">
                        <th class="px-3 py-2 font-semibold">Kode</th>
                        <th class="px-3 py-2 font-semibold">Bahan</th>
                        <th class="px-3 py-2 font-semibold">Harga terakhir</th>
                        <th class="px-3 py-2 font-semibold">Tanggal harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                    @forelse ($bahans as $bahan)
                        <tr>
                            <td class="px-3 py-2">{{ $bahan->kode }}</td>
                            <td class="px-3 py-2">{{ $bahan->nama_bahan }}</td>
                            <td class="px-3 py-2">
                                Rp {{ number_format((float) $bahan->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2">
                                {{ $bahan->harga_supplier_diperbarui_pada?->format('d/m/Y H:i') ?? 'Belum tersedia' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-3 py-4 text-center text-gray-500" colspan="4">
                                Belum ada data bahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
