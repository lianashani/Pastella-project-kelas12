<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Field yang boleh diisi (termasuk gambar)
    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
        'id_jenis',
        'gambar',
    ];

    // Relasi ke Jenis
    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'id_jenis', 'id');
    }

    // ✅ Relasi ke detail penjualan (perbaiki nama agar sesuai di Blade)
    public function detail_penjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_produk', 'id');
    }

    // 🔁 Opsional: Akses langsung ke semua transaksi penjualan produk ini
    public function penjualans()
    {
        return $this->hasManyThrough(
            Penjualan::class,
            DetailPenjualan::class,
            'id_produk', // Foreign key di detail_penjualans
            'id',        // Foreign key di penjualans
            'id',        // Local key di produk
            'id_penjualan' // Local key di detail_penjualans
        );
    }
}
