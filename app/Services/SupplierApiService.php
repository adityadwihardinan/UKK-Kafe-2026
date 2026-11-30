<?php

namespace App\Services;

use App\Models\Bahan;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use RuntimeException;

class SupplierApiService
{
    public function syncLatestPrices(): int
    {
        // 1. Mengambil konfigurasi API supplier
        $url = config('services.supplier.url');
        $apiKey = config('services.supplier.api_key');

        if (
            ! is_string($url) || trim($url) === '' ||
            ! is_string($apiKey) || trim($apiKey) === ''
        ) {
            throw new RuntimeException(
                'URL API dan API key supplier harus diatur di file .env.'
            );
        }

        $url = trim($url);
        $apiKey = trim($apiKey);

        // 2. Memvalidasi URL API
        if (
            filter_var($url, FILTER_VALIDATE_URL) === false ||
            ! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)
        ) {
            throw new RuntimeException(
                'URL API supplier tidak valid. Harga terakhir tetap digunakan.'
            );
        }

        // 3. Menghubungi API supplier
        try {
            $response = Http::acceptJson()
                ->withHeader('X-API-KEY', $apiKey)
                ->timeout(10)
                ->get($url);
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'API supplier tidak dapat dihubungi. Harga terakhir tetap digunakan.',
                previous: $exception
            );
        }

        // 4. Memastikan respons berhasil
        if (! $response->successful()) {
            throw new RuntimeException(
                "API supplier mengembalikan HTTP {$response->status()}. Harga terakhir tetap digunakan."
            );
        }

        // 5. Membaca respons JSON
        $payload = $response->json();

        if (! is_array($payload)) {
            throw new RuntimeException(
                'Respons API supplier bukan JSON yang valid. Harga terakhir tetap digunakan.'
            );
        }

        // 6. Mengambil tanggal pembaruan supplier
        try {
            $updatedAt = isset($payload['diperbarui'])
                ? Carbon::parse($payload['diperbarui'])
                : now();
        } catch (\Throwable $exception) {
            throw new RuntimeException(
                'Tanggal pembaruan supplier tidak valid. Harga terakhir tetap digunakan.',
                previous: $exception
            );
        }

        // 7. Mengambil daftar harga bahan
        $prices = $payload['data'] ?? $payload['harga_bahan'] ?? null;

        if (! is_array($prices) || ! array_is_list($prices) || empty($prices)) {
            throw new RuntimeException(
                'Format data harga supplier tidak valid. Harga terakhir tetap digunakan.'
            );
        }

        // 8. Memvalidasi dan menyiapkan data harga
        $normalizedPrices = [];

        foreach ($prices as $price) {
            if (! is_array($price)) {
                throw new RuntimeException(
                    'Format data harga supplier tidak valid.'
                );
            }

            $code = $price['kode'] ?? $price['kode_bahan'] ?? null;
            $amount = $price['harga_satuan']
                ?? $price['harga_per_satuan']
                ?? $price['harga']
                ?? null;

            if (
                ! is_string($code) ||
                trim($code) === '' ||
                ! is_numeric($amount) ||
                $amount < 0
            ) {
                throw new RuntimeException(
                    'Data kode atau harga dari supplier tidak valid.'
                );
            }

            $normalizedPrices[] = [
                'kode' => trim($code),
                'harga_satuan' => $amount,
                'harga_supplier_diperbarui_pada' => $updatedAt,
            ];
        }

        // 9. Memperbarui harga bahan di database
        $updatedCount = DB::transaction(function () use ($normalizedPrices): int {
            $updatedCount = 0;

            foreach ($normalizedPrices as $price) {
                $bahan = Bahan::query()
                    ->where('kode', $price['kode'])
                    ->first();

                if (! $bahan) {
                    continue;
                }

                $bahan->harga_satuan = $price['harga_satuan'];
                $bahan->harga_supplier_diperbarui_pada =
                    $price['harga_supplier_diperbarui_pada'];

                $bahan->save();

                $updatedCount++;
            }

            return $updatedCount;
        });

        if ($updatedCount === 0) {
            throw new RuntimeException(
                'Harga dari supplier diterima, tetapi tidak ada kode bahan yang cocok dengan data lokal. Harga terakhir tetap digunakan.'
            );
        }

        return $updatedCount;
    }
}
