<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahans', function (Blueprint $table): void {
            $table->timestamp('harga_supplier_diperbarui_pada')->nullable();
        });

        DB::table('bahans')
            ->whereNotNull('updated_at')
            ->update(['harga_supplier_diperbarui_pada' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('bahans', function (Blueprint $table): void {
            $table->dropColumn('harga_supplier_diperbarui_pada');
        });
    }
};
