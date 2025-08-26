@extends('layouts.master')
@section('title', 'dashboard')
@section('content')

<div class="col-sm-12 col-xl-12">
    <div class="bg-secondary rounded h-100 p-4">
        <h2 class="mb-4">Halaman Tambah Stok Produk</h2>

        <form action="/produk/{{$produk->id}}/simpanstok" method="POST">
        @csrf

        <div class="form-floating mb-3">

            <select hidden required  name="id_jenis" class="form-select" id="id_jenis"
                aria-label="Floating label select example">
                <option selected>Pilih</option>
                @foreach ($jenis as $item )
                <option value="{{$item->id}}"  {{ $item->id == $produk->id_jenis ? 'selected' : '' }}>{{ $item->id }} - {{ $item->nama_jenis }}</option>
                @endforeach

            </select>

            <label for="floatingSelect">Nama Jenis</label>
        </div>

        <div hidden class="form-floating mb-3">
            <input required value="{{$produk->nama_produk}}" type="text" class="form-control" id="floatingInput" name="nama_produk"
                placeholder="Masukkan Nama Produk">
            <label for="floatingInput">Nama Produk</label>
        </div>

        <div hidden class="form-floating mb-3">
            <input required value="{{$produk->harga}}" type="number" class="form-control" id="floatingInput" name="harga"
                placeholder="Masukkan Harga">
            <label for="floatingInput">Harga Produk</label>
        </div>

        <div class="form-floating mb-3">
            <input required value="{{$produk->stok}}" type="number" class="form-control" min="1" id="floatingInput" name="stok"
                placeholder="Masukkan Stok">
            <label for="floatingPassword">Stok Produk</label>
        </div>


        <a href="/produk" class="btn btn-primary">Kembali</a> -
        <button class="btn btn-success" type="submit">Perbarui Stok</button>

    </form>


    </div>


@endsection
