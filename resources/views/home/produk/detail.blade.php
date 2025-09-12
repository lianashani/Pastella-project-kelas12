@extends('layouts.master')
@section('title', 'Detail Produk')
@section('content')

<style>
    .product-img-lg {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 10px;
    }

    .price {
        font-size: 1.5rem;
        font-weight: bold;
        color: #ff5722;
    }
</style>

<div class="container py-4">
    <div class="row">
        <div class="col-md-6">
            @if($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" class="product-img-lg" alt="{{ $produk->nama_produk }}">
            @else
                <img src="{{ asset('images/no-image.png') }}" class="product-img-lg" alt="No Image">
            @endif
        </div>
        <div class="col-md-6 text-white">
            <h2>{{ $produk->nama_produk }}</h2>
            <p class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
            <p><strong>Jenis:</strong> {{ $produk->jenis->nama_jenis ?? '-' }}</p>
            <p><strong>Stok:</strong> {{ $produk->stok }}</p>

            @if($produk->stok > 0)
                <span class="badge bg-success mb-2">Tersedia</span>
            @else
                <span class="badge bg-danger mb-2">Stok Habis</span>
            @endif

            {{-- <p class="mt-3">{{ $produk->deskripsi }}</p> --}}
            <br>

            <a href="{{ route('katalog.index') }}" class="btn btn-secondary"> Kembali ke Katalog</a>
        </div>
    </div>
</div>

@endsection
