@extends('layouts.master')
@section('title', 'Produk')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">Halaman Data Produk</h2>
            <div>
                <a style="display: inline-block;" href="/produk/tambah" class="btn btn-primary">Tambah Data</a>
                <a style="display: inline-block;" href="/produk/stokmasuk" class="btn btn-success">Tambah Data Stok</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark" id="table1">
                <thead>
                    <tr class="text-white">
                        <th scope="col">No</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produk as $produk)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                         <td class="text-center">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}"
                                     alt="Gambar Produk"
                                     class="rounded"
                                     style="width: 80px; object-fit: cover;">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{$produk->jenis->nama_jenis}}</td>
                        <td>{{$produk->nama_produk}}</td>
                        <td>Rp.{{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td>{{$produk->stok}}</td>

                        <td>
                            @if($produk->stok > 0)

                            @else
                                <span class="badge bg-danger">Stok Habis</span>
                            @endif

                            <a class="btn btn-sm btn-warning" href="/produk/{{$produk->id}}/edit">Edit</a>
                            <a class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus?')" href="/produk/{{$produk->id}}/hapus">Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
