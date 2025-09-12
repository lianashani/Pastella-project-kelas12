<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Produk;
use App\Models\Jenis;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik jumlah data
        $produkCount = Produk::count();
        $userCount = User::count();
        $jenisCount = Jenis::count();
        $penjualanCount = Penjualan::count();

        // Mengambil semua produk dan penjualan
        $produkList = Produk::all();
        $penjualanList = Penjualan::with('user')->get();

        // Mengambil barang terlaris (produk yang paling sering dibeli)
        $barangTerlaris = DetailPenjualan::select('id_produk', DB::raw('SUM(jumlah) as total_dibeli'))
            ->groupBy('id_produk')
            ->orderByDesc('total_dibeli')
            ->limit(5) // Ambil 5 produk terlaris
            ->get();

        return view('home.dashboard', compact(
            'userCount',
            'produkCount',
            'jenisCount',
            'penjualanCount',
            'produkList',
            'penjualanList',
            'barangTerlaris'  // Mengirimkan data barang terlaris
        ));
    }
}
