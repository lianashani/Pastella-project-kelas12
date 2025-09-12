@extends('layouts.master')
@section('title', 'Keranjang Belanja')
@section('content')

<div class="container py-4">
    <h2 class="text-white mb-4">Keranjang Belanja</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($keranjang) > 0)
        <table class="table table-dark table-bordered">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($keranjang as $id => $item)
                    @php $subtotal = $item['harga'] * $item['jumlah']; $total += $subtotal; @endphp
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                        <td>{{ $item['jumlah'] }}</td>
                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('keranjang.hapus', $id) }}" method="POST">
                                @csrf
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr class="fw-bold bg-black">
                    <td colspan="3">Total</td>
                    <td colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('checkout.index') }}" class="btn btn-success">Checkout</a>
        <a href="{{ route('katalog.index') }}" class="btn btn-secondary">Lanjut Belanja</a>
    @else
        <div class="alert alert-warning">Keranjang kosong.</div>
        <a href="{{ route('katalog.index') }}" class="btn btn-primary">Belanja Sekarang</a>
    @endif
</div>

@endsection
