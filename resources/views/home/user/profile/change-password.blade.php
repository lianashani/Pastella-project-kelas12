@extends('layouts.master')
@section('content')

<div class="content-wrapper bg-dark text-light">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card bg-secondary text-light shadow-lg">
                        <div class="card-header bg-dark">
                            <h1 class="text-light">🔒 Ganti Password</h1>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">
                                <form method="POST" action="/change-password/simpan">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Password Baru</label>
                                        <input type="password" name="password" class="form-control bg-dark text-light border-light" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" class="form-control bg-dark text-light border-light" required>
                                    </div>
                                    <button type="submit" class="btn btn-outline-light">💾 Simpan</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
