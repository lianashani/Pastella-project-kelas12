<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        return view('home.keranjang.index', compact('keranjang'));
    }

    public function tambah($id)
    {
        $produk = Produk::findOrFail($id);

        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            // Jika sudah ada produk di keranjang, tambah jumlahnya
            if ($keranjang[$id]['jumlah'] < $produk->stok) {
                $keranjang[$id]['jumlah']++;
            }
        } else {
            // Tambah produk baru ke keranjang
            $keranjang[$id] = [
                'nama' => $produk->nama_produk,
                'harga' => $produk->harga,
                'jumlah' => 1,
                'stok' => $produk->stok
            ];
        }

        session(['keranjang' => $keranjang]);
        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function hapus($id)
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('home.keranjang.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
