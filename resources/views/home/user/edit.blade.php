@extends('layouts.master')
@section('title', 'dashboard')
@section('content')

<div class="col-sm-12 col-xl-12">
    <div class="bg-secondary rounded h-100 p-4">
        <h2 class="mb-4">Edit Data User</h2>

        <form action="/user/{{$user->id}}/update" method="POST">
        @csrf
        <div class="form-floating mb-3">
            <input required value="{{$user->name}}" type="text" class="form-control" id="floatingInput" name="name"
                placeholder="Masukkan Nama">
            <label for="floatingInput">Nama</label>
        </div>

        <div class="form-floating mb-3">
            <input required value="{{$user->email}}" type="email" class="form-control" id="floatingInput" name="email"
                placeholder="name@example.com">
            <label for="floatingInput">Email address</label>
        </div>

        <div hidden class="form-floating mb-3">
            <input  value="{{$user->password}}" type="password" class="form-control" id="floatingPassword" name="password"
                placeholder="Password">
            <label for="floatingPassword">Password</label>
        </div>

        <div class="form-floating mb-3">
            <select required name="role" class="form-select" id="floatingSelect"
                aria-label="Floating label select example">
                <option selected>Pilih</option>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
            </select>
            <label for="floatingSelect">Role</label>
        </div>



        <a href="/user" class="btn btn-primary">Kembali</a> -
        <button class="btn btn-success" type="submit">Perbarui Data</button>

    </form>


    </div>


@endsection
