@extends('layouts.master')
@section('title', 'Pelanggan Sering Beli')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-light rounded p-4">
        <h3>Daftar Pelanggan yang Sering Membeli</h3>

        <a href="/penjualan" class="btn btn-warning">Kembali</a>
        <table class="table table-dark mt-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Total Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->atas_nama ?? 'Tidak Diketahui' }}</td>
                    <td>{{ $item->total_transaksi }}x</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
