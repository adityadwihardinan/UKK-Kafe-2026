<?php

namespace Tests\Feature;

use App\Filament\Widgets\MarginPerMenuWidget;
use App\Filament\Widgets\PenjualanPerMenuWidget;
use App\Models\Bahan;
use App\Models\Detail_pesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Resep;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardMenuAnalyticsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('detail_pesanans');
        Schema::dropIfExists('pesanans');
        Schema::dropIfExists('reseps');
        Schema::dropIfExists('bahans');
        Schema::dropIfExists('menus');

        Schema::create('menus', function (Blueprint $table): void {
            $table->id('id_menu');
            $table->string('nama_menu');
            $table->decimal('harga_jual', 10, 2);
            $table->string('status_menu');
            $table->timestamps();
        });

        Schema::create('bahans', function (Blueprint $table): void {
            $table->id('id_bahan');
            $table->string('kode');
            $table->string('nama_bahan');
            $table->decimal('stok', 10, 2);
            $table->decimal('batas_minimum', 10, 2);
            $table->string('satuan_dasar');
            $table->decimal('harga_satuan', 10, 2);
            $table->timestamps();
        });

        Schema::create('reseps', function (Blueprint $table): void {
            $table->id('id_resep');
            $table->unsignedBigInteger('id_menu');
            $table->unsignedBigInteger('id_bahan');
            $table->decimal('takaran', 10, 2);
            $table->timestamps();
        });

        Schema::create('pesanans', function (Blueprint $table): void {
            $table->id('id_pesanan');
            $table->unsignedBigInteger('id_user');
            $table->integer('nomor_meja');
            $table->string('metode_bayar');
            $table->string('status');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('biaya_layanan', 10, 2);
            $table->decimal('pajak', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });

        Schema::create('detail_pesanans', function (Blueprint $table): void {
            $table->id('detail_pesanan');
            $table->unsignedBigInteger('id_menu');
            $table->unsignedBigInteger('id_pesanan');
            $table->integer('jumlah');
            $table->decimal('harda_jual', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_sales_widget_filters_period_and_excludes_cancelled_orders(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Kopi Susu',
            'harga_jual' => 10000,
            'status_menu' => 'aktif',
        ]);

        $this->createSale($menu, 'selesai', '2026-03-10 10:00:00', 2, 20000);
        $this->createSale($menu, 'selesai', '2026-02-28 10:00:00', 1, 10000);
        $this->createSale($menu, 'dibatalkan', '2026-03-15 10:00:00', 3, 30000);

        Livewire::test(PenjualanPerMenuWidget::class)
            ->filterTable('periode', [
                'dari' => '2026-03-01',
                'sampai' => '2026-03-31',
            ])
            ->assertCountTableRecords(1)
            ->assertTableColumnStateSet('jumlah_terjual', 2, $menu->id_menu)
            ->assertTableColumnStateSet('total_penjualan', 20000, $menu->id_menu);
    }

    public function test_margin_widget_calculates_recipe_cost_and_margin(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Kopi Susu',
            'harga_jual' => 10000,
            'status_menu' => 'aktif',
        ]);

        $coffee = Bahan::create([
            'kode' => 'BHN-01',
            'nama_bahan' => 'Kopi',
            'stok' => 100,
            'batas_minimum' => 10,
            'satuan_dasar' => 'g',
            'harga_satuan' => 1000,
        ]);

        $milk = Bahan::create([
            'kode' => 'BHN-02',
            'nama_bahan' => 'Susu',
            'stok' => 100,
            'batas_minimum' => 10,
            'satuan_dasar' => 'ml',
            'harga_satuan' => 500,
        ]);

        Resep::create([
            'id_menu' => $menu->id_menu,
            'id_bahan' => $coffee->id_bahan,
            'takaran' => 2,
        ]);

        Resep::create([
            'id_menu' => $menu->id_menu,
            'id_bahan' => $milk->id_bahan,
            'takaran' => 1,
        ]);

        Livewire::test(MarginPerMenuWidget::class)
            ->assertCanSeeTableRecords([$menu])
            ->assertTableColumnStateSet('hpp', 2500, $menu)
            ->assertTableColumnStateSet('margin', 7500, $menu);
    }

    private function createSale(
        Menu $menu,
        string $status,
        string $createdAt,
        int $quantity,
        float $subtotal,
    ): void {
        $pesanan = Pesanan::create([
            'id_user' => 1,
            'nomor_meja' => 1,
            'metode_bayar' => 'tunai',
            'status' => $status,
            'subtotal' => $subtotal,
            'biaya_layanan' => 0,
            'pajak' => 0,
            'total' => $subtotal,
        ]);

        $pesanan->forceFill([
            'created_at' => $createdAt,
        ])->save();

        Detail_pesanan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_menu' => $menu->id_menu,
            'jumlah' => $quantity,
            'harda_jual' => $menu->harga_jual,
            'subtotal' => $subtotal,
        ]);
    }
}
