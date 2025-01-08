@extends('layouts.master')
@section('title', 'jenis')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">Halaman Data Jenis</h2>
            <a href="/jenis/tambah" class="btn btn-primary">Tambah Data</a>
        </div>
        <div class="table-responsive">
            <table class="table table-dark" id="table1">
                <thead>
                    <tr class="text-white">
                        <th scope="col">No</th>
                        <th scope="col">Nama Jenis</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $jenis as $jenis )
                    <tr>

                        <td>{{$loop->iteration}}</td>
                        <td>{{$jenis->nama_jenis}}</td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="/jenis/{{$jenis->id}}/edit">Edit</a>

                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>
        </div>
    </div>


@endsection
