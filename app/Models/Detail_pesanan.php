<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail_pesanan extends Model
{
    protected $table = 'detail_pesanans';
    protected $primaryKey = 'detail_pesanan';

    protected $fillable = [
        'id_menu',
        'id_pesanan',
        'jumlah',
        'harda_jual',
        'subtotal',

    ];
    public function menu(){
        return $this->belongsTo(Menu::class,'id_menu','id_menu');
    }
        public function pesanan(){
        return $this->belongsTo(Pesanan::class,'id_pesanan','id_pesanan');
    }

}
