@extends('layouts.master')
@section('title', 'Katalog Produk')
@section('content')

<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .product-img {
        height: 200px;
        object-fit: cover;
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        height: 2.5em;
        overflow: hidden;
    }

    .price {
        font-size: 1.1rem;
        font-weight: bold;
        color: #ff5722;
    }
</style>

<div class="container py-4">
    <h2 class="mb-4 text-white">Katalog Produk</h2>

    {{-- Search form with filter --}}
<form action="{{ route('katalog.index') }}" method="GET" class="mb-4">
    <div class="row g-2">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk...">
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </div>
        <div class="col-md-4">
            <select name="jenis" class="form-select" onchange="this.form.submit()">
                <option value=""> Semua Jenis </option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis->id }}" {{ request('jenis') == $jenis->id ? 'selected' : '' }}>
                        {{ $jenis->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</form>


    <div class="row">
        @forelse($produkList as $produk) {{-- Pastikan memakai $produkList --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card product-card bg-dark text-white h-100 border-0">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" class="card-img-top product-img" alt="{{ $produk->nama_produk }}">
                    @else
                        <img src="{{ asset('images/no-image.png') }}" class="card-img-top product-img" alt="No Image">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $produk->nama_produk }}</h5>
                        <p class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                        <p class="mb-1">Stok: {{ $produk->stok }}</p>
                        <p class="mb-2">Jenis: {{ $produk->jenis->nama_jenis ?? '-' }}</p>

                        <div class="mt-auto">
                            @if($produk->stok > 0)
                                <span class="badge bg-success mb-2">Tersedia</span>
                                @if (Auth()->user()->role == 'kasir')
                                    <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success w-100">+ Keranjang</button>
                                </form>
                                    @endif
                                    <br>
                                    <a href="{{ route('produk.detail', ['id' => $produk->id]) }}" class="btn btn-danger">Lihat detail</a>
                            @else
                                <span class="badge bg-danger mb-2">Stok Habis</span>
                                <button class="btn btn-sm btn-secondary w-100" disabled>Habis</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">Produk tidak ditemukan.</div>
            </div>
        @endforelse
    </div>
</div>

@endsection
