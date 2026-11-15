<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detail_stok_masuk extends Model
{
    protected $table = 'detail_stok_masuks';

    protected $primaryKey = 'id_detail_stok';

    protected $fillable = [
        'id_stok_masuk',
        'id_bahan',
        'jumlah',
    ];

    // Relasi ke stok_masuks
    public function stokMasuk(): BelongsTo
    {
        return $this->belongsTo(
            StokMasuk::class,
            'id_stok_masuk',
            'id_stok_masuk'
        );
    }

    // Relasi ke bahans
    public function bahan(): BelongsTo
    {
        return $this->belongsTo(
            Bahan::class,
            'id_bahan',
            'id_bahan'
        );
    }
}
