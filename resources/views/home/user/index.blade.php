@extends('layouts.master')
@section('title', 'user')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">Halaman Data User</h2>
            <a href="/user/tambah" class="btn btn-primary">Tambah Data</a>
           
        </div>
        @if (session('success'))
        <div
            class="alert alert-primary alert-dismissible fade show"
            role="alert"
        >
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>
            {{session('success')}}
            
        </div>             
    @endif
        <div class="table-responsive">
            <table class="table table-dark" id="table1">
                <thead>
                    <tr class="text-white">
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Username</th>
                        <th scope="col">Role</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $user as $user )
                    <tr>

                        <td>{{$loop->iteration}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->role}}</td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="/user/{{$user->id}}/edit">Edit</a>
                            <a class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus?')" href="/user/{{$user->id}}/hapus">Hapus</a>
                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>
        </div>
    </div>


@endsection
