<?php

namespace Tests\Feature;

use App\Filament\Resources\StokMasuks\Pages\ListStokMasuks;
use App\Filament\Resources\StokMasuks\Widgets\BahanMenipisWidget;
use App\Models\Bahan;
use App\Models\Stok_masuk;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class StokMasukTableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('email')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('stok_masuks', function (Blueprint $table): void {
            $table->id('id_stok_masuk');
            $table->unsignedBigInteger('id_user');
            $table->dateTime('tanggal');
            $table->text('catatan');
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
    }

    public function test_stock_in_table_displays_saved_records(): void
    {
        $user = User::create([
            'name' => 'Manager',
            'role' => 'manajer',
            'email' => 'manager@example.test',
            'password' => 'password',
        ]);

        $record = Stok_masuk::create([
            'id_user' => $user->id,
            'tanggal' => now(),
            'catatan' => 'Stok bahan awal',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($user);

        Livewire::test(ListStokMasuks::class)
            ->assertCanSeeTableRecords([$record])
            ->assertSee('Daftar Bahan Menipis')
            ->assertTableColumnExists('id_stok_masuk')
            ->assertTableColumnExists('user.name')
            ->assertTableColumnExists('tanggal')
            ->assertTableColumnExists('catatan');
    }

    public function test_low_stock_widget_includes_stock_at_or_below_minimum(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $belowMinimum = Bahan::create([
            'kode' => 'BHN-01',
            'nama_bahan' => 'Kopi',
            'stok' => 2,
            'batas_minimum' => 3,
            'satuan_dasar' => 'g',
            'harga_satuan' => 1000,
        ]);

        $atMinimum = Bahan::create([
            'kode' => 'BHN-02',
            'nama_bahan' => 'Susu',
            'stok' => 3,
            'batas_minimum' => 3,
            'satuan_dasar' => 'ml',
            'harga_satuan' => 1500,
        ]);

        $aboveMinimum = Bahan::create([
            'kode' => 'BHN-03',
            'nama_bahan' => 'Gula',
            'stok' => 4,
            'batas_minimum' => 3,
            'satuan_dasar' => 'g',
            'harga_satuan' => 500,
        ]);

        Livewire::test(BahanMenipisWidget::class)
            ->assertCanSeeTableRecords([$belowMinimum, $atMinimum])
            ->assertCanNotSeeTableRecords([$aboveMinimum])
            ->assertTableColumnExists('nama_bahan')
            ->assertTableColumnExists('stok')
            ->assertTableColumnExists('batas_minimum');
    }
}
