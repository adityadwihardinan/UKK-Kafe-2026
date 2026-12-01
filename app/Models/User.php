<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;
    // tabel yg di proteksi
    protected $table ='users';
    protected $primaryKey ='id';

    // Kolom yg boleh di isi
    protected $fillable = [
        'name',
        'role',
        'email',
        'password',
        'nomorHp',
    ];
    public function pesanan(){
        return $this->hasMany(Pesanan::class, 'id_user', 'id');
    }

    public function stok_masuk(){
    return $this->hasMany(Stok_masuk::class, 'id_user', 'id');
    }
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->role === 'manajer';
        }

        if ($panel->getId() === 'kasir') {
            return $this->role === 'kasir';
        }

        return false;
    }

}
