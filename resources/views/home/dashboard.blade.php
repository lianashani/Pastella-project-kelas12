@extends('layouts.master')
@section('title', 'dashboard')
@section('content')

            <!-- Sale & Revenue Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <div class="ms-3">
                                <p class="mb-2">JUMLAH USER</p>
                                <h6 class="mb-0">{{$userCount}}</h6>

                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <div class="ms-3">
                                <p class="mb-2">JUMLAH JENIS</p>
                                <h6 class="mb-0">{{$jenisCount}}</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <div class="ms-3">
                                <p class="mb-2">JUMLAH PRODUK</p>
                                <h6 class="mb-0">{{$produkCount}}</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <div class="ms-3">
                                <p class="mb-2">JUMLAH TRANSAKSI</p>
                                <h6 class="mb-0">{{$penjualanCount}}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sale & Revenue End -->


            <!-- Sales Chart Start -->
            <!-- Sales Chart End -->


            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="mb-0">Riwayat Stok</h2>

                    </div>
                    <div class="table-responsive">
                        <table class="table table-dark" id="table1">
                            <thead>
                                <tr class="text-white">
                                    <th scope="col">No</th>

                                    <th scope="col">Nama Produk</th>

                                    <th scope="col">Stok</th>
                                    <th>Status</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ( $produkList as $produk )
                                <tr>

                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$produk->nama_produk}}</td>
                                    <td>{{$produk->stok}}</td>
                                    <td>
                                      @if ($produk->stok >=50)
                                      <span class="badge bg-success" >Cukup</span>
                                      @else
                                      <span class="badge bg-danger" >Kurang</span>
                                      @endif
                                    </td>
                                </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

                <div class="container-fluid pt-4 px-4">
                    <div class="bg-secondary text-center rounded p-4">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h2 class="mb-0">Riwayat Penjualan</h2>

                        </div>
                        <div class="table-responsive">
                            <table class="table table-dark" id="table2">
                                <thead>
                                    <tr class="text-white">
                                        <th scope="col">No</th>
                                        <th scope="col">Id User</th>
                                        <th scope="col">Atas Nama</th>
                                        <th scope="col">Total Harga</th>
                                        <th scope="col">Bayar</th>
                                        <th scope="col">Kembalian</th>
                                        <th scope="col">Opsi Makanan</th>
                                        <th scope="col">Tanggal Penjualan</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ( $penjualanList as $penjualan )
                                    <tr>

                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$penjualan->user->name}}</td>
                                        <td>{{$penjualan->atas_nama}}</td>
                                        <td>Rp.{{number_format ($penjualan->total_harga, 0,',','.')}}</td>
                                        <td>Rp.{{number_format ($penjualan->bayar, 0, ',','.')}}</td>
                                        <td>Rp.{{number_format($penjualan->kembali, 0,',','.')}}</td>
                                        <td>{{$penjualan->opsi_makanan}}</td>
                                        <td>{{$penjualan->created_at}}</td>
                                        <td>
                                            @if ($penjualan->total_harga == 0)
                                            <span class="badge bg-danger" >Belum Selesai</span>
                                            @else
                                            <span class="badge bg-success" >Selesai</span>
                                            @endif
                                        </td>

                                    </tr>

                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>






@endsection
