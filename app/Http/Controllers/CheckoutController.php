<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        // Pastikan keranjang ada dan tidak kosong
        $keranjang = session()->get('keranjang', []);
        if (count($keranjang) == 0) {
            return redirect()->route('keranjang.index')->with('warning', 'Keranjang masih kosong!');
        }

        // Ambil data user
        $user = User::all();  // Ambil semua user

        // Tampilkan halaman checkout dengan data user
        return view('home.checkout.index', compact('keranjang', 'user'));
    }

    public function store(Request $request)
{
    $request->validate([
        'id_user' => 'required|exists:users,id',
        'atas_nama' => 'required|string|max:255',
        'bayar' => 'required|numeric|min:0',
    ]);

    $keranjang = session('keranjang', []);
    if (empty($keranjang)) {
        return back()->with('warning', 'Keranjang kosong.');
    }

    $total_harga = 0;
    foreach ($keranjang as $item) {
        $total_harga += $item['harga'] * $item['jumlah'];
    }

    if ($request->bayar < $total_harga) {
        return back()->with('error', 'Jumlah pembayaran kurang dari total belanja.');
    }

    $penjualan = Penjualan::create([
        'id_user' => $request->id_user,
        'atas_nama' => $request->atas_nama,
        'notes' => $request->notes,
        'total_harga' => $total_harga,
        'bayar' => $request->bayar,
        'kembali' => $request->bayar - $total_harga,
    ]);

    foreach ($keranjang as $id_produk => $item) {
        DetailPenjualan::create([
            'id_penjualan' => $penjualan->id,
            'id_produk' => $id_produk,
            'harga' => $item['harga'],
            'jumlah' => $item['jumlah'],
            'subtotal' => $item['harga'] * $item['jumlah'],
        ]);

        $produk = Produk::find($id_produk);
        if ($produk) {
            $produk->decrement('stok', $item['jumlah']);
        }
    }

    session()->forget('keranjang');

        return redirect("/penjualan")->with("success", "Detail penjualan berhasil ditambahkan");
}

}
