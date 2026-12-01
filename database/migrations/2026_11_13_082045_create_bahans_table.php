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
        Schema::create('bahans', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->string('kode');
            $table->string('nama_bahan', 25);
            $table->decimal('stok');
            $table->decimal('batas_minimum');
            $table->enum('satuan_dasar', ['g','ml','pcs']);
            $table->decimal('harga_satuan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahans');
    }
};
