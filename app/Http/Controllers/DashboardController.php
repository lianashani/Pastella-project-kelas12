<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Produk;
use App\Models\Jenis;
use App\Models\Penjualan;


use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $produkCount = Produk::count();
        $userCount = user::count();
        $jenisCount = jenis::count();
        $penjualanCount = penjualan::count();
        $produkList = Produk::all();
        $penjualanList = Penjualan::all();
        return view('home.dashboard', compact('userCount','produkCount','jenisCount','penjualanCount','produkList','penjualanList'));
    }
}
