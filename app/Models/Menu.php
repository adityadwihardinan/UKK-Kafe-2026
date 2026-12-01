<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'kode',
        'nama_menu', 
        'harga_jual',
        'status_menu',
    ];

    public function resep (){
        return $this ->hasMany(Resep::class, 'id_menu','id_menu');
    }

    public function detail_pesanan(){
        return $this ->hasMany(Detail_pesanan::class, 'id_menu','id_menu');
    }

}
 