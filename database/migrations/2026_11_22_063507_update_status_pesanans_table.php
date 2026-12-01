<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->enum('status', [
                'baru',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('baru')->change();
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->enum('status', [
                'baru',
                'diproses',
                'selesai'
            ])->default('baru')->change();
        });
    }
};