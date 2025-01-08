<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Jenis;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = produk::all();
        $jenis = Jenis::all();
        return view("home.produk.index", compact("produk", "jenis"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $jenis = Jenis::all();
        return view("home.produk.tambah", compact("jenis"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        produk::create([
           "nama_produk" => $request ->nama_produk,
           "harga" => $request ->harga,
           "stok" => $request ->stok,
           "id_jenis" => $request -> id_jenis,
        ]);

        return redirect('/produk');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function stokmasuk()
    {
        $produk = produk::all();
        $jenis = Jenis::all();
        return view("home.produk.stokmasuk", data: compact("produk", "jenis"));
    }

    public function tambahstok(string $id)
    {

       $produk = produk::find($id);
       $jenis = Jenis::all();
        return view('home.produk.tambahstok', compact('produk','jenis'));
    }


    public function simpan(Request $request, string $id)
    {
        $produk = produk::find($id);
        $produk->update([
           "stok" => $request -> stok + $produk['stok'] ,
        ]);
        // ????
        // $produk->increments('stok', $produk['jumlah']);
        return redirect('/produk');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

       $produk = produk::find($id);
       $jenis = Jenis::all();
        return view('home.produk.edit', compact('produk','jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = produk::find($id);
        $produk->update([
           "nama_produk" => $request ->nama_produk,
           "harga" => $request ->harga,
           "stok" => $request ->stok,
           "id_jenis" => $request ->id_jenis,
        ]);
        return redirect('/produk');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = produk::find($id);
        $produk->delete();
        return redirect('/produk');
    }

    public function laporanstok()
    {
        $produk = produk::all();
        return view('home.produk.laporanstok', compact('produk'));

    }
}
