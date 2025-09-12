@extends('layouts.master')
@section('title', 'Laporan Barang Paling Sering Dibeli')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-light rounded p-4">
        <h3>Laporan Barang yang Paling Sering Dibeli oleh Pelanggan</h3>

        <table class="table table-dark mt-4">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Nama Pelanggan</th>
                    <th>Total Dibeli</th>
                    <th>Total Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->produk->nama_produk ?? 'Tidak Diketahui' }}</td>
                    <td>{{ $item->atas_nama ?? 'Tidak Diketahui' }}</td>
                    <td>{{ $item->total_dibeli }}</td>
                    <td>{{ $item->total_transaksi }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
