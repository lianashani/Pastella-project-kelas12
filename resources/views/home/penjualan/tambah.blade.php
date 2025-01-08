@extends('layouts.master')
@section('title', 'dashboard')
@section('content')

<div class="col-sm-12 col-xl-12">
    <div class="bg-secondary rounded h-100 p-4">
        <h2 class="mb-4">Tambah Data Penjualan</h2>

        <form action="/penjualan/simpan" method="POST">
        @csrf

        <div class="form-floating mb-3">
            <select required  name="id_user" class="form-select" id="id_user"
                aria-label="Floating label select example">
                {{-- <option selected>Pilih</option> --}}
                @foreach ($user as $item )
                <option value="{{$item->id}}"  >{{ $item->id }} - {{ $item->name }}</option>
                @endforeach
            </select>
            <label for="floatingSelect">Nama user</label>
        </div>

        <div class="form-floating mb-3">
            <input required type="text" class="form-control" id="floatingInput" name="atas_nama"
                placeholder="Masukkan Nama">
            <label for="floatingInput">Atas Nama</label>
        </div>

        <div class="form-floating mb-3">
            <select required name="opsi_makanan" class="form-select" id="floatingSelect"
                aria-label="Floating label select example">
                <option selected>Pilih</option>
                <option value="dine-in">Dine-in</option>
                <option value="take-away">Take Away</option>
            </select>
            <label for="floatingSelect">Opsi Makanan</label>
        </div>

        <div hidden class="form-floating mb-3">
            <input readonly type="number" class="form-control" id="floatingInput" name="total_harga"
                placeholder="Masukkan Total Harga">
            <label for="floatingInput">Total Harga</label>
        </div>

        <div hidden class="form-floating mb-3">
            <input readonly type="number" class="form-control" id="floatingInput" name="bayar"
                placeholder="Masukkan Total Bayar">
            <label for="floatingInput">Bayar</label>
        </div>

        <div hidden class="form-floating mb-3">
            <input readonly type="number" class="form-control" id="floatingInput" name="kembali"
                placeholder="Masukkan Total Kembali">
            <label for="floatingInput">Kembali</label>
        </div>


        <a href="/penjualan" class="btn btn-primary">Kembali</a> -
        <button class="btn btn-success" type="submit">Simpan Data</button>

    </form>


    </div>


@endsection
