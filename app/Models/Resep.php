<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'reseps';
    protected $primaryKey = 'id_resep';

    protected $fillable = [
        'kode_menu',
        'id_menu',
        'id_bahan',
        'takaran',

    ];

    public function menu (){
        // relasi ke menu, satu resep dimiliki satu menu,fk          pk
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
    public function bahan (){
        // relasi ke bahan,                      fk          pk
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }


}


