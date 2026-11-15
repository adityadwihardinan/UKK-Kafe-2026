<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table ='bahans';

    protected $fillable = [
        'nama_bahan',
        'stok',
        'batas_minimum',
        'satuan_dasar',
        'harga_satuan',
    ];
    public function resep (){
        // relasi ke bahan,                      fk          pk
        return $this->hasMany(Resep::class, 'id_bahan', 'id_bahan');
    }
    
}
