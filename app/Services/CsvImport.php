<?php
namespace App\Services;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class CsvImport
{
    // Membaca file CSV
    private function bacaCsv(string $path): array
    {
        $isi = Storage::disk('public')->get($path);

        // Menangani encoding UTF-16
        if (str_starts_with($isi, "\xFF\xFE") ||
            str_starts_with($isi, "\xFE\xFF")) {
            $isi = mb_convert_encoding($isi, 'UTF-8', 'UTF-16');
        }

        // Menghapus BOM UTF-8
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi);

        $file = fopen('php://temp', 'r+');
        fwrite($file, $isi);
        rewind($file);

        $header = fgetcsv($file);

        if (!$header) {
            fclose($file);
            throw new RuntimeException('Header CSV tidak ditemukan.');
        }

        $header = array_map(
            fn($kolom) => strtolower(trim($kolom)),
            $header
        );

        $rows = [];

        while (($row = fgetcsv($file)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }

            $rows[] = array_combine($header, array_map(
                fn($nilai) => trim((string) $nilai),
                $row
            ));
        }

        fclose($file);

        return $rows;
    }

    // Menjalankan proses impor dan transaksi
    private function proses(callable $callback): array
    {
        try {
            $jumlah = DB::transaction($callback);

            return [
                'success' => true,
                'message' => $jumlah . ' data berhasil diimpor.'
            ];

        } catch (Throwable $e) {

            report($e);

            return [
                'success' => false,
                'message' => 'Impor gagal: ' . $e->getMessage()
            ];
        }
    }

    // IMPOR BAHAN
    public function importBahan(string $path): array
    {
        return $this->proses(function () use ($path) {

            $rows = $this->bacaCsv($path);

            foreach ($rows as $row) {

                if (!in_array($row['satuan'], ['g', 'ml', 'pcs'])) {
                    throw new RuntimeException(
                        'Satuan bahan tidak valid: ' . $row['satuan']
                    );
                }

                Bahan::updateOrCreate(
                    ['kode' => $row['kode']],
                    [
                        'nama_bahan' => $row['nama_bahan'],
                        'stok' => $row['stok_awal'],
                        'batas_minimum' => 0,
                        'satuan_dasar' => $row['satuan'],
                        'harga_satuan' => $row['harga_per_satuan'],
                    ]
                );
            }

            return count($rows);
        });
    }

    // IMPOR MENU
    public function importMenu(string $path): array
    {
        return $this->proses(function () use ($path) {

            $rows = $this->bacaCsv($path);

            foreach ($rows as $row) {

                Menu::updateOrCreate(
                    ['kode' => $row['kode']],
                    [
                        'nama_menu' => $row['nama_menu'],
                        'kategori' => $row['kategori'],
                        'harga_jual' => $row['harga_jual'],
                        'status_menu' => 'aktif',
                    ]
                );
            }

            return count($rows);
        });
    }

    // IMPOR RESEP
    public function importResep(string $path): array
    {
        return $this->proses(function () use ($path) {

            $rows = $this->bacaCsv($path);

            foreach ($rows as $row) {

                // Cari menu berdasarkan kode
                $menu = Menu::where('kode', $row['kode_menu'])->first();

                if (!$menu) {
                    throw new RuntimeException(
                        'Menu tidak ditemukan: ' . $row['kode_menu']
                    );
                }

                // Cari bahan berdasarkan nama
                $bahan = Bahan::whereRaw(
                    'LOWER(nama_bahan) = ?',
                    [mb_strtolower($row['nama_bahan'])]
                )->first();

                if (!$bahan) {
                    throw new RuntimeException(
                        'Bahan tidak ditemukan: ' . $row['nama_bahan']
                    );
                }

                // Periksa kesesuaian satuan
                if ($bahan->satuan_dasar !== $row['satuan']) {
                    throw new RuntimeException(
                        'Satuan bahan tidak sesuai: ' . $row['nama_bahan']
                    );
                }

                // Simpan resep
                Resep::updateOrCreate(
                    [
                        'id_menu' => $menu->id_menu,
                        'id_bahan' => $bahan->id_bahan,
                    ],
                    [
                        'takaran' => $row['takaran'],
                    ]
                );
            }

            return count($rows);
        });
    }
}
