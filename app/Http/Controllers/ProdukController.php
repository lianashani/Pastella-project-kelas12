<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all();
        $jenis = Jenis::all();
        return view("home.produk.index", compact("produk",  "jenis"));
    }
    public function katalog(Request $request)
{
    $query = Produk::with('jenis');

    // pencarian
    if ($request->has('q') && $request->q != '') {
        $query->where('nama_produk', 'like', '%' . $request->q . '%');
    }

    $produkList = $query->orderBy('nama_produk')->get();

    // Filter by jenis
    if ($request->filled('jenis')) {
        $query->where('id_jenis', $request->jenis);
    }

    $produkList = $query->get(); // or paginate

    $jenisList = Jenis::all();

    return view('home.produk.katalog', compact('produkList', 'jenisList'));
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
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer|min:1',
            'id_jenis'    => 'required|exists:jenis,id',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create([
            "nama_produk" => $request->nama_produk,
            "harga"       => $request->harga,
            "stok"        => $request->stok,
            "id_jenis"    => $request->id_jenis,
            "gambar"      => $gambarPath,
        ]);

        return redirect('/produk');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $produk = Produk::with('jenis')->findOrFail($id);
         return view('home.produk.detail', compact('produk'));
    }

    public function stokmasuk()
    {
        $produk = Produk::all();
        $jenis = Jenis::all();
        return view("home.produk.stokmasuk", compact("produk", "jenis"));
    }

    public function tambahstok(string $id)
    {
        $produk = Produk::find($id);
        $jenis = Jenis::all();
        return view('home.produk.tambahstok', compact('produk','jenis'));
    }

    public function simpan(Request $request, string $id)
    {
        $produk = Produk::find($id);
        $produk->update([
           "stok" => $request->stok + $produk->stok,
        ]);
        return redirect('/produk');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produk = Produk::find($id);
        $jenis = Jenis::all();
        return view('home.produk.edit', compact('produk','jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer|min:1',
            'id_jenis'    => 'required|exists:jenis,id',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $produk = Produk::find($id);

        $gambarPath = $produk->gambar;
        if ($request->hasFile('gambar')) {
            // hapus gambar lama kalau ada
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update([
            "nama_produk" => $request->nama_produk,
            "harga"       => $request->harga,
            "stok"        => $request->stok,
            "id_jenis"    => $request->id_jenis,
            "gambar"      => $gambarPath,
        ]);

        return redirect('/produk');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::find($id);
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();
        return redirect('/produk');
    }

    public function laporanstok()
    {
        $produk = Produk::all();
        return view('home.produk.laporanstok', compact('produk'));
    }


}
