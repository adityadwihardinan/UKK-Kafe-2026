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
        Schema::create('detail_stok_masuks', function (Blueprint $table) {
            $table->id('id_detail_stok');

            $table->foreignId('id_stok_masuk')
                ->constrained('stok_masuks', 'id_stok_masuk');
            $table->foreignId('id_bahan')
                ->constrained('bahans', 'id_bahan');
            $table->decimal('jumlah', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_stok_masuks');
    }
};
