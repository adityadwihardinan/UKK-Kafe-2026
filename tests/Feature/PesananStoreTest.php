<?php

namespace Tests\Feature;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PesananStoreTest extends TestCase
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

        Schema::create('menus', function (Blueprint $table): void {
            $table->id('id_menu');
            $table->string('kode')->nullable();
            $table->string('nama_menu');
            $table->decimal('harga_jual', 10, 2);
            $table->string('status_menu');
            $table->timestamps();
        });

        Schema::create('bahans', function (Blueprint $table): void {
            $table->id('id_bahan');
            $table->string('nama_bahan');
            $table->decimal('stok', 10, 2);
            $table->timestamps();
        });

        Schema::create('reseps', function (Blueprint $table): void {
            $table->id('id_resep');
            $table->string('kode_menu')->nullable();
            $table->unsignedBigInteger('id_menu');
            $table->unsignedBigInteger('id_bahan');
            $table->decimal('takaran', 10, 2);
            $table->timestamps();
        });

        Schema::create('pesanans', function (Blueprint $table): void {
            $table->id('id_pesanan');
            $table->unsignedBigInteger('id_user');
            $table->string('nama_pemesan');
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
            $table->decimal('jumlah', 10, 2);
            $table->decimal('harda_jual', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    public function test_order_is_saved_with_the_logged_in_cashier(): void
    {
        $user = User::create([
            'name' => 'Kasir',
            'role' => 'kasir',
            'email' => 'kasir@example.test',
            'password' => 'password',
        ]);

        $menu = Menu::create([
            'nama_menu' => 'Kopi',
            'harga_jual' => 22000,
            'status_menu' => 'aktif',
        ]);

        $bahan = Bahan::create([
            'nama_bahan' => 'Kopi',
            'stok' => 10,
        ]);

        Resep::create([
            'id_menu' => $menu->id_menu,
            'id_bahan' => $bahan->id_bahan,
            'takaran' => 1,
        ]);

        $response = $this->actingAs($user)
            ->withSession([
                'keranjang' => [
                    $menu->id_menu => ['jumlah' => 2],
                ],
            ])
            ->post(route('kasir.pesanan.store'), [
                'nama_pemesan' => 'Adi',
                'nomor_meja' => 1,
                'metode_bayar' => 'qris',
            ]);

        $pesanan = Pesanan::firstOrFail();

        $response->assertRedirect(route('kasir.pesanan.struk', $pesanan->id_pesanan));
        $this->assertSame($user->id, $pesanan->id_user);
        $this->assertEquals(2200, $pesanan->biaya_layanan);
        $this->assertDatabaseHas('detail_pesanans', [
            'id_pesanan' => $pesanan->id_pesanan,
            'id_menu' => $menu->id_menu,
            'harda_jual' => 22000,
        ]);
    }
}
