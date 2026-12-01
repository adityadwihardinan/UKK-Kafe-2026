<?php

namespace Database\Seeders;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Database\Seeder;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. IMPORT DATA BAHAN
        $this->importCsv(database_path('seeders/csv/bahan.csv'), function ($row) {
            Bahan::updateOrCreate(
                ['kode' => $row['kode']], // Sesuaikan header CSV Anda
                [
                    'nama_bahan'       => $row['nama_bahan'],
                    'satuan_dasar'     => $row['satuan'],
                    'harga_satuan' => $row['harga_per_satuan'],
                    'stok'             => $row['stok'] ?? 0,
                    'batas_minimum'    => $row['batas_minimum'] ?? 0,
                ]
            );
        });

        // 2. IMPORT DATA MENU
        $this->importCsv(database_path('seeders/csv/menu.csv'), function ($row) {
            Menu::updateOrCreate(
                ['kode' => $row['kode']], // Atau gunakan 'nama_menu' jika tidak ada kode
                [
                    'nama_menu'  => $row['nama_menu'],
                    'harga_jual' => $row['harga_jual'],
                    'status_menu'  => true,
                ]
            );
        });

        // 3. IMPORT DATA RESEP (Mencocokkan kode menu & kode bahan ke ID database)
        $this->importCsv(database_path('seeders/csv/resep.csv'), function ($row) {
            $menu  = Menu::where('kode', $row['kode'])->first();
            $bahan = Bahan::where('kode', $row['kode'])->first();

            if ($menu && $bahan) {
                Resep::updateOrCreate(
                    [
                        'id_menu'  => $menu->id_menu,   // Sesuaikan dengan Primary Key tabel menu
                        'id_bahan' => $bahan->id_bahan, // Sesuaikan dengan Primary Key tabel bahan
                    ],
                    [
                        'takaran' => $row['takaran'],
                    ]
                );
            }
        });
    }

    /**
     * Fungsi bantu untuk membaca file CSV menjadi array asosiatif
     */
    private function importCsv(string $filePath, callable $callback): void
    {
        if (!file_exists($filePath)) {
            return;
        }

        $file = fopen($filePath, 'r');
        // Ganti ',' menjadi ';' jika pemisah di file CSV Anda menggunakan titik koma
        $header = fgetcsv($file, 1000, ','); 

        // Membersihkan karakter tersembunyi (BOM) pada header pertama jika CSV dibuat dari Excel
        if ($header) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        }

        while (($data = fgetcsv($file, 1000, ',')) !== false) {
            if (count($header) === count($data)) {
                $row = array_combine($header, $data);
                $callback($row);
            }
        }

        fclose($file);
    }
}