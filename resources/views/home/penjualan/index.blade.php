@extends('layouts.master')
@section('title', 'penjualan')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">Halaman Data Penjualan</h2>
            <div>
                @if (Auth()->user()->role == 'kasir')
            <a style="display: inline-block;" href="/penjualan/tambah" class="btn btn-primary">Tambah Data</a>
                        {{-- <a  style="display: inline-block;" href="/pelanggan/sering-beli"><i class="fa fa-users"></i> Pelanggan Sering Beli</a> --}}
            {{-- <a  style="display: inline-block;" href="/laporan/barang-terlaris"><i class="fa fa-box"></i> Laporan Barang Terlaris</a> --}}

            @endif
            @if (Auth()->user()->role == 'admin')
            <a style="display: inline-block;" href="/penjualan/laporan" target="_blank" class="btn btn-success">Laporan Penjualan</a>
            @endif
             </div>

        </div>
        <div class="table-responsive">
            <table class="table table-dark" id="table1">
                <thead>
                    <tr class="text-white">
                        <th scope="col">No</th>
                        <th scope="col">User</th>
                        <th scope="col">Atas Nama</th>
                        <th scope="col">Total Harga</th>
                        <th scope="col">Bayar</th>
                        <th scope="col">Kembalian</th>
                        <th scope="col">Catatan</th>
                        <th scope="col">Tanggal Penjualan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $penjualan as $penjualan )
                    <tr>

                        <td>{{$loop->iteration}}</td>
                        <td>{{$penjualan->user->name}}</td>
                        <td>{{$penjualan->atas_nama}}</td>
                        <td>Rp.{{number_format ($penjualan->total_harga, 0,',','.')}}</td>
                        <td>Rp.{{number_format ($penjualan->bayar, 0, ',','.')}}</td>
                        <td>Rp.{{number_format($penjualan->kembali, 0,',','.')}}</td>
                        <td>{{$penjualan->notes}}</td>
                        <td>{{$penjualan->created_at}}</td>
                        <td>

                            @if ($penjualan->total == 0 && $penjualan->bayar == 0 && $penjualan->kembali == 0)
                            <a class="btn btn-warning" href="/penjualan/{{$penjualan->id}}/detail">Lengkapi Pesanan</a>
                             @else
                            <a class="btn btn-info" href="/penjualan/{{$penjualan->id}}/struk" target="blank">Cetak Struk</a>
                             @endif
                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>
        </div>
    </div>


@endsection
