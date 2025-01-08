@extends('layouts.master')
@section('title', 'dashboard')
@section('content')

<div class="col-sm-12 col-xl-12">
    <div class="bg-secondary rounded h-100 p-4">
        <h2 class="mb-4">Edit Data Jenis</h2>

        <form action="/jenis/{{$jenis->id}}/update" method="POST">
        @csrf
        <div class="form-floating mb-3">
            <input required value="{{$jenis->nama_jenis}}" type="text" class="form-control" id="floatingInput" name="nama_jenis"
                placeholder="Masukkan Nama Jenis">
            <label for="floatingInput">Nama Jenis</label>
        </div>

        <a href="/jenis" class="btn btn-primary">Kembali</a> -
        <button class="btn btn-success" type="submit">Perbarui Data</button>

    </form>


    </div>


@endsection
