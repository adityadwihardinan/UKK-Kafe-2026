<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        return $this->belongsTo(Stok_masuk::class, 'id_stok_masuk', 'id_stok_masuk');
    }

    // Relasi ke bahans
    public function bahan(): BelongsTo
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }

    protected static function booted(): void {
        // menambahkan stok dari detail disimpan
        static::created(function (detail_stok_masuk $detail){
            $detail->bahan()->increment('stok', $detail->jumlah);
        });

        // // jika jumlah detail di edit
        // static::created(function (detail_stok_masuk $detail){
        //     $detail->bahan()->increment('stok', $detail->jumlah);
        // });
    }



}
