<?php

namespace Tests\Feature;

use App\Filament\Resources\Bahans\BahanResource;
use App\Filament\Resources\Menus\MenuResource;
use App\Filament\Resources\Reseps\Pages\ListReseps;
use App\Filament\Resources\Reseps\ResepResource;
use App\Filament\Resources\StokMasuks\StokMasukResource;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class ResepResourceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_recipe_table_shows_related_menu_and_ingredient_names(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Kopi Susu',
            'harga_jual' => 12000,
            'status_menu' => 'aktif',
        ]);

        $bahan = Bahan::create([
            'kode' => 'BHN-01',
            'nama_bahan' => 'Kopi',
            'stok' => 100,
            'batas_minimum' => 10,
            'satuan_dasar' => 'g',
            'harga_satuan' => 500,
        ]);

        $resep = Resep::create([
            'id_menu' => $menu->id_menu,
            'id_bahan' => $bahan->id_bahan,
            'takaran' => 18,
        ]);

        Livewire::test(ListReseps::class)
            ->assertCanSeeTableRecords([$resep])
            ->assertTableColumnStateSet('menu.nama_menu', 'Kopi Susu', $resep)
            ->assertTableColumnStateSet('bahan.nama_bahan', 'Kopi', $resep);
    }

    public function test_resource_navigation_labels_are_singular_and_have_no_underscores(): void
    {
        $this->assertSame('Menu', MenuResource::getNavigationLabel());
        $this->assertSame('Bahan', BahanResource::getNavigationLabel());
        $this->assertSame('Resep', ResepResource::getNavigationLabel());
        $this->assertSame('Stok Masuk', StokMasukResource::getNavigationLabel());
    }
}
