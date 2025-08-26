<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // field yang boleh diisi (termasuk gambar)
    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
        'id_jenis',
        'gambar',
    ];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'id_jenis', 'id');
    }

    public function detailpenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_produk', 'id');
    }
}
