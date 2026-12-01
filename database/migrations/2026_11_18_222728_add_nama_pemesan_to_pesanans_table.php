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
    Schema::table('pesanans', function (Blueprint $table) {
        $table->string('nama_pemesan', 100)->nullable()
            ->after('id_user');
    });
}

public function down(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        $table->dropColumn('nama_pemesan');
    });
}
};
