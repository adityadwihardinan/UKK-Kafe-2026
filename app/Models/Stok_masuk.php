<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Stok_masuk extends Model
{
    protected $table = 'stok_masuks';

    protected $primaryKey = 'id_stok_masuk';

    protected $fillable = [
        'id_user',
        'tanggal',
        'catatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    // Relasi ke tabel detail_stok_masuks
    public function detail_stok_masuks(): HasMany
    {
        return $this->hasMany(detail_stok_masuk::class, 'id_stok_masuk', 'id_stok_masuk');
    }
}
