<?php

namespace Tests\Feature;

use App\Models\Bahan;
use App\Services\SupplierApiService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class SupplierApiServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('bahans', function (Blueprint $table): void {
            $table->id('id_bahan');
            $table->string('kode');
            $table->string('nama_bahan');
            $table->decimal('stok', 10, 2);
            $table->decimal('batas_minimum', 10, 2);
            $table->string('satuan_dasar');
            $table->decimal('harga_satuan', 10, 2);
            $table->timestamp('harga_supplier_diperbarui_pada')->nullable();
            $table->timestamps();
        });

        config([
            'services.supplier.url' => 'https://supplier.example.test/prices',
            'services.supplier.api_key' => 'test-key',
        ]);
    }

    public function test_it_updates_prices_and_price_dates_from_the_supplier(): void
    {
        $bahan = Bahan::create([
            'kode' => 'KOPI-01',
            'nama_bahan' => 'Kopi',
            'stok' => 10,
            'batas_minimum' => 2,
            'satuan_dasar' => 'g',
            'harga_satuan' => 1000,
        ]);

        Http::fake([
            '*' => Http::response([
                'diperbarui' => '2026-11-20 10:30:00',
                'data' => [[
                    'kode' => 'KOPI-01',
                    'nama' => 'Kopi',
                    'satuan_dasar' => 'g',
                    'harga_per_satuan' => 2500,
                ]],
            ]),
        ]);

        $updatedCount = app(SupplierApiService::class)->syncLatestPrices();

        $this->assertSame(1, $updatedCount);
        $this->assertEquals(2500, (float) $bahan->fresh()->harga_satuan);
        $this->assertSame('2026-11-20 10:30:00', $bahan->fresh()->harga_supplier_diperbarui_pada->format('Y-m-d H:i:s'));
        Http::assertSent(fn (Request $request): bool => $request->hasHeader('X-API-KEY', 'test-key'));
    }

    public function test_it_keeps_the_last_saved_price_and_date_when_the_supplier_fails(): void
    {
        $bahan = Bahan::create([
            'kode' => 'KOPI-01',
            'nama_bahan' => 'Kopi',
            'stok' => 10,
            'batas_minimum' => 2,
            'satuan_dasar' => 'g',
            'harga_satuan' => 1900,
            'harga_supplier_diperbarui_pada' => '2026-11-18 09:00:00',
        ]);

        Http::fake(['*' => Http::response([], 401)]);

        try {
            app(SupplierApiService::class)->syncLatestPrices();
            $this->fail('A failed supplier response must be reported.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('HTTP 401', $exception->getMessage());
        }

        $bahan->refresh();
        $this->assertEquals(1900, (float) $bahan->harga_satuan);
        $this->assertSame('2026-11-18 09:00:00', $bahan->harga_supplier_diperbarui_pada->format('Y-m-d H:i:s'));
    }

    public function test_it_keeps_the_last_saved_price_and_date_when_the_configured_url_is_invalid(): void
    {
        $bahan = Bahan::create([
            'kode' => 'KOPI-01',
            'nama_bahan' => 'Kopi',
            'stok' => 10,
            'batas_minimum' => 2,
            'satuan_dasar' => 'g',
            'harga_satuan' => 1900,
            'harga_supplier_diperbarui_pada' => '2026-11-18 09:00:00',
        ]);
        config(['services.supplier.url' => 'not-a-valid-url']);

        try {
            app(SupplierApiService::class)->syncLatestPrices();
            $this->fail('An invalid supplier URL must be reported.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('URL API supplier tidak valid', $exception->getMessage());
        }

        $bahan->refresh();
        $this->assertEquals(1900, (float) $bahan->harga_satuan);
        $this->assertSame('2026-11-18 09:00:00', $bahan->harga_supplier_diperbarui_pada->format('Y-m-d H:i:s'));
    }

    public function test_it_reports_when_supplier_codes_do_not_match_local_ingredients(): void
    {
        $bahan = Bahan::create([
            'kode' => 'LOCAL-01',
            'nama_bahan' => 'Kopi',
            'stok' => 10,
            'batas_minimum' => 2,
            'satuan_dasar' => 'g',
            'harga_satuan' => 1900,
            'harga_supplier_diperbarui_pada' => '2026-11-18 09:00:00',
        ]);
        Http::fake([
            '*' => Http::response([
                'data' => [[
                    'kode' => 'SUPPLIER-01',
                    'harga' => 2500,
                ]],
            ]),
        ]);

        try {
            app(SupplierApiService::class)->syncLatestPrices();
            $this->fail('Unmatched supplier codes must be reported.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tidak ada kode bahan yang cocok', $exception->getMessage());
        }

        $bahan->refresh();
        $this->assertEquals(1900, (float) $bahan->harga_satuan);
        $this->assertSame('2026-11-18 09:00:00', $bahan->harga_supplier_diperbarui_pada->format('Y-m-d H:i:s'));
    }
}
