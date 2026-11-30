<x-filament-panels::page>
    <x-filament::section>
        <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
            Harga dan tanggal di bawah ini berasal dari pembaruan supplier terakhir. 
        </p>
        <p class="mb-4 text-sm text-gray-600 dark:text-gray-400" >
            Jika API tidak dapat dihubungi, harga tersimpan tetap digunakan.
        </p>

        <div class="overflow-x-auto">
            <table class="w-full text-start text-sm" style="border-collapse: collapse; border: 1px solid rgba(156, 163, 175, 0.4);">
                <thead>
                    <tr style="background-color: rgba(156, 163, 175, 0.1);">
                        <th class="px-3 py-2 font-semibold" style="border: 1px solid rgba(156, 163, 175, 0.4);">Kode</th>
                        <th class="px-3 py-2 font-semibold" style="border: 1px solid rgba(156, 163, 175, 0.4);">Bahan </th>
                        <th class="px-3 py-2 font-semibold" style="border: 1px solid rgba(156, 163, 175, 0.4);">Harga terakhir</th>
                        <th class="px-3 py-2 font-semibold" style="border: 1px solid rgba(156, 163, 175, 0.4);">Tanggal harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bahans as $bahan)
                        <tr>
                            <td class="px-3 py-2" style="border: 1px solid rgba(156, 163, 175, 0.4);">{{ $bahan->kode }}</td>
                            <td class="px-3 py-2" style="border: 1px solid rgba(156, 163, 175, 0.4);">{{ $bahan->nama_bahan }}</td>
                            <td class="px-3 py-2" style="border: 1px solid rgba(156, 163, 175, 0.4);">
                                Rp {{ number_format((float) $bahan->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2" style="border: 1px solid rgba(156, 163, 175, 0.4);">
                                {{ $bahan->harga_supplier_diperbarui_pada?->format('d/m/Y H:i') ?? 'Belum tersedia' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-3 py-4 text-center text-gray-500" colspan="4" style="border: 1px solid rgba(156, 163, 175, 0.4);">
                                Belum ada data bahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>