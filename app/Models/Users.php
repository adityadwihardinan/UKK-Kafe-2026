<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    // tabel yg di proteksi
    protected $table ='user';
    protected $primaryKey ='id';

    // Kolom yg boleh di isi
    protected $fillable = [
        'nama',
        'password',
        'nomorHp',
    ];
    public function pesanan(){
        return $this->hasMany(Pesanan::class, 'id_pesanan', 'id');
    }

    public function stok_masuk(){
    return $this->hasMany(Stok_masuk::class, 'id_user', 'id');
}

}
