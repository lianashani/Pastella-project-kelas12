<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;

use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = Penjualan::all();
        $user = user::all();
        return view("home.penjualan.index", compact("penjualan","user"));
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
        Penjualan::create([
            'id_user' => $request->id_user,
            'atas_nama'=> $request->atas_nama,
            'total_harga'=> 0,
            'bayar'=> 0,
            'kembali'=> 0,
            'opsi_makanan'=> $request->opsi_makanan,
        ]);
        return redirect('/penjualan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function detail(string $id)
    {
        $penjualan = Penjualan::find($id);
        $produk = Produk::all();
        $detail = DetailPenjualan::all();
        return view('home.penjualan.detail', compact('penjualan','produk','detail',));
    }

    /**
     * Update the specified resource in storage.
     */
    public function addDetail(Request $request, string $id)
    {
                $penjualan = penjualan::find($id);

                $total_harga = 0;
                foreach ($request->products as $product) {
                    $detail = Detailpenjualan::create([
                        'id_penjualan' => $penjualan->id,
                        'id_produk' => $product['id_produk'],
                        'harga' => $product['harga'],
                        'jumlah' => $product['jumlah'],
                        'subtotal' => (int)$product['harga'] * (int)$product['jumlah'],

                    ]);

                    if (!$detail) {
                        return redirect()->back()->with('error', 'Gagal menyimpan detail penjualan.');
                    }

                    $produk = Produk::find($product['id_produk']);
                    $produk->decrement('stok', $product['jumlah']); // decrement stok

                    $total_harga += $product['harga'] * $product['jumlah'];
                }


                $penjualan->total_harga = $request->total_harga; // masuk total
                $penjualan->bayar = $request->bayar; // ambil dari input bayar
                $penjualan->kembali = $request->kembali; //perhitungn kembali
                $penjualan->save(); // simpan


                return redirect("/penjualan")->with("success", "Detail penjualan berhasil ditambahkan");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function struk(string $id)
    {
        $penjualan = penjualan::with( 'user')->find($id);
        $detailpenjualan = detailpenjualan::where('id_penjualan', $id)->with('produk')->get();
        return view('home.penjualan.struk', [
            'penjualan' => $penjualan,
            'detailpenjualan' => $detailpenjualan,
        ]);
    }

    public function laporan()
    {
        $penjualan = Penjualan::all();
        return view('home.penjualan.laporan', compact('penjualan'));

    }
}
