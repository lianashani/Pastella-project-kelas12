<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $guarded = [
        "id",
    ];

    public function jenis() {
        return $this -> belongsTo(jenis::class, "id_jenis","id");
    }

    public function detailpenjualan() {
        return $this -> hasMany(detailpenjualan::class, "id_produk","id");
    }
}

