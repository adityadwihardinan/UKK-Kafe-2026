<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_user')
                    ->constrained('users','id');
            $table->integer('nomor_meja');
            $table->enum('metode_bayar',['QRIS','Tunai']);
            $table->enum('status',['baru','diproses','selesai']);
            $table->decimal('subtotal',10,2);
            $table->decimal('biaya_layanan', 10,2);
            $table->decimal('pajak', 10,2);
            $table->decimal('total', 10,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
