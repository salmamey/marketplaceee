<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GambarProduk extends Model
{
    protected $table = 'gambar_produks';
    protected $primaryKey = 'id_gambar';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_produk',
        'nama_gambar',
        'gambar',
    ];

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
