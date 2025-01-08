@extends('layouts.master')
@section('title', 'produk')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">Halaman Data Stok</h2>
            <div>
            <a style="display: inline-block;" href="/produk" class="btn btn-primary">Kembali</a>
            <a style="display: inline-block;" href="/produk/laporanstok" target="_blank" class="btn btn-success">Laporan Stok</a>
        </div>

        </div>
        <div class="table-responsive">
            <table class="table table-dark" id="table1">
                <thead>
                    <tr class="text-white">
                        <th scope="col">No</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $produk as $produk )
                    <tr>

                        <td>{{$loop->iteration}}</td>
                        <td>{{$produk->jenis->nama_jenis}}</td>
                        <td>{{$produk->nama_produk}}</td>
                        <td>{{$produk->stok}}</td>

                        <td>
                            <a class="btn btn-sm btn-warning" href="/produk/{{$produk->id}}/tambahstok">Tambah Stok</a>
                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>

        </div>
    </div>


@endsection
