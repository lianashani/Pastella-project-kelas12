@extends('layouts.master')
@section('title', 'Checkout')
@section('content')

<div class="container py-4">
    <h2 class="text-white mb-4">Checkout</h2>

    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="row">
            {{-- FORM INPUT --}}
            <div class="col-md-6">
                <div class="form-floating mb-3">
                    <select required name="id_user" class="form-select" id="id_user">
                        @foreach ($user as $item)
                            <option value="{{ $item->id }}">{{ $item->id }} - {{ $item->name }}</option>
                        @endforeach
                    </select>
                    <label for="id_user">Nama User</label>
                </div>

                <div class="form-floating mb-3">
                    <input required type="text" class="form-control" id="atas_nama" name="atas_nama" placeholder="Masukkan Nama">
                    <label for="atas_nama">Atas Nama</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="notes" name="notes" placeholder="Masukkan Catatan (Opsional)">
                    <label for="notes">Catatan</label>
                </div>


                <div class="form-floating mb-3">
                    <input required type="number" class="form-control" id="bayar" name="bayar" placeholder="Jumlah Pembayaran" oninput="hitungKembalian()">
                    <label for="bayar">Jumlah Pembayaran</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="kembalian" readonly placeholder="Kembalian">
                    <label for="kembalian">Kembalian</label>
                </div>

            </div>

            {{-- KERANJANG --}}
            <div class="col-md-6">
                <h5 class="text-white">Detail Keranjang</h5>
                <table class="table table-dark table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('keranjang', []) as $item)
                            @php
                                $subtotal = $item['harga'] * $item['jumlah'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td>{{ $item['nama'] }}</td>
                                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td>{{ $item['jumlah'] }}</td>
                                <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="fw-bold bg-black">
                            <td colspan="3">Total</td>
                            <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <input type="hidden" name="total_harga" value="{{ $total }}">

        <div class="text-end mt-3">
            <button type="submit" class="btn btn-success">Proses Pembayaran</button>
        </div>
    </form>
</div>

<script>
    function hitungKembalian() {
        const bayar = parseFloat(document.getElementById('bayar').value) || 0;
        const total = {{ $total }};
        const kembali = bayar - total;

        document.getElementById('kembalian').value = (kembali >= 0)
            ? 'Rp ' + kembali.toLocaleString('id-ID')
            : 'Rp 0';
    }

    function hitungKembalian() {
    const bayar = parseFloat(document.getElementById('bayar').value) || 0;
    const total = {{ $total }};
    const kembali = bayar - total;

    if (bayar < total) {
        document.getElementById('kembalian').value = 'Pembayaran kurang!';
    } else {
        document.getElementById('kembalian').value = 'Rp ' + kembali.toLocaleString('id-ID');
    }
}

</script>

@endsection
