<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = Penjualan::all();
        $user = User::all();
        return view("home.penjualan.index", compact("penjualan", "user"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::all();
        return view("home.penjualan.tambah", compact("user"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'atas_nama' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        Penjualan::create([
            'id_user' => $request->id_user,
            'atas_nama'=> $request->atas_nama,
            'total_harga'=> 0,
            'bayar'=> 0,
            'kembali'=> 0,
            'notes'       => $request->notes ?? '',
        ]);

        return redirect('/penjualan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function detail(string $id)
    {
        $penjualan = Penjualan::find($id);
        $produk = Produk::all();
        $detail = DetailPenjualan::all();
        return view('home.penjualan.detail', compact('penjualan', 'produk', 'detail'));
    }

    /**
     * Add detail penjualan.
     */
    public function addDetail(Request $request, string $id)
    {
        $penjualan = Penjualan::find($id);

        // Inisialisasi total harga untuk penjualan
        $total_harga = 0;

        foreach ($request->products as $product) {
            // Simpan detail penjualan
            $detail = DetailPenjualan::create([
                'id_penjualan' => $penjualan->id,
                'id_produk' => $product['id_produk'],
                'harga' => $product['harga'],
                'jumlah' => $product['jumlah'],
                'subtotal' => (int)$product['harga'] * (int)$product['jumlah'],
            ]);

            if (!$detail) {
                return redirect()->back()->with('error', 'Gagal menyimpan detail penjualan.');
            }

            // Update stok produk
            $produk = Produk::find($product['id_produk']);
            $produk->decrement('stok', $product['jumlah']); // decrement stok

            // Hitung total harga penjualan
            $total_harga += $product['harga'] * $product['jumlah'];
        }

        // Update total harga, bayar, dan kembali di penjualan
        $penjualan->total_harga = $total_harga;
        $penjualan->bayar = $request->bayar; // Bayar dari form
        $penjualan->kembali = $request->kembali; // Kembalian dari form
        $penjualan->save(); // Simpan perubahan pada penjualan

        return redirect("/penjualan")->with("success", "Detail penjualan berhasil ditambahkan");
    }

    /**
     * Show the struk for the specified resource.
     */
    public function struk(string $id)
    {
        $penjualan = Penjualan::with('user')->find($id);
        $detailpenjualan = DetailPenjualan::where('id_penjualan', $id)
            ->with('produk')
            ->get();

        return view('home.penjualan.struk', [
            'penjualan' => $penjualan,
            'detailpenjualan' => $detailpenjualan,
        ]);
    }

    /**
     * Laporan penjualan
     */
     public function laporan(Request $request)
    {
        $query = Penjualan::query();

        if ($request->filter == 'weekly') {
            // Data minggu ini (Senin sampai Minggu)
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($request->filter == 'monthly') {
            // Data bulan ini
            $query->whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year);
        } elseif ($request->filter == 'custom') {
            if ($request->start_date) {
                // Dari start_date sampai hari ini (endOfDay())
                $query->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    now()->endOfDay()
                ]);
            }
        }

        $penjualan = $query->with('user')->latest()->get();

        return view('home.penjualan.laporan', compact('penjualan'));
    }
    /**
     * Laporan pelanggan yang sering beli
     */
    public function pelangganSeringBeli()
    {
        // Ambil daftar 'atas_nama' yang paling sering muncul
        $data = Penjualan::select('atas_nama', DB::raw('COUNT(*) as total_transaksi'))
            ->groupBy('atas_nama')
            ->orderByDesc('total_transaksi')
            ->get();

        return view('home.penjualan.pelanggan-sering-beli', compact('data'));
    }

    /**
     * Laporan barang terlaris
     */
    public function barangTerlaris()
    {
        $data = DetailPenjualan::with(['produk', 'penjualan'])
            ->select(
                'id_produk',
                'penjualan.atas_nama',
                DB::raw('SUM(jumlah) as total_dibeli'),
                DB::raw('COUNT(id_penjualan) as total_transaksi')
            )
            ->join('penjualans as penjualan', 'penjualan.id', '=', 'detail_penjualans.id_penjualan')
            ->groupBy('id_produk', 'penjualan.atas_nama')
            ->orderByDesc('total_dibeli')
            ->get();

        return view('home.penjualan.barang-terlaris', compact('data'));
    }
}
