<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table ='bahans';
    protected $primaryKey = 'id_bahan';

    protected $fillable = [
        'kode',
        'nama_bahan',
        'stok',
        'batas_minimum',
        'satuan_dasar',
        'harga_satuan',
        'harga_supplier_diperbarui_pada',
    ];

    protected $casts = [
        'harga_supplier_diperbarui_pada' => 'datetime',
    ];

    public function resep (){
        // relasi ke bahan,                      fk          pk
        return $this->hasMany(Resep::class, 'id_bahan', 'id_bahan');
    }
     public function detailStokMasuks(): HasMany
    {
        return $this->hasMany(Detail_stok_masuks::class,'id_bahan','id_bahan');
    }
    
}
