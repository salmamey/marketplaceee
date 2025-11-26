<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $primaryKey = 'id_kategori'; // primary key sesuai migration
    public $timestamps = true;

    protected $fillable = [
        'nama_kategori',
    ];

    // Relasi 1 kategori -> banyak produk
    public function produks()
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}
