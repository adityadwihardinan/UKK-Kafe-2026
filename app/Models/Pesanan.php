<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'nama_pemesan',
        'id_user',
        'nomor_meja',
        'metode_bayar',
        'status',
        'subtotal',
        'biaya_layanan',
        'pajak',
        'total', 

    ];

    public function users(){
        return $this->belongsTo(Users::class,'id_user','id');
    }
    public function detail_pesanan(){
        return $this->hasMany(Detail_pesanan::class,'id_pesanan','id_pesanan');
    }


}
