@extends('layouts.master')
@section('title', 'Detail Penjualan')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">Detail Penjualan</h2>
        </div>

        <form action="/penjualan/{{ $penjualan->id }}/addDetail" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-dark" id="productTable">
                    <thead>
                        <tr class="text-white">
                            <th scope="col">Id Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">SubTotal</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productRows">
                        <tr>
                            <td>
                                <select class="form-control" name="products[0][id_produk]" onchange="updateHarga(this)" required>
                                    <option value="">Pilih Produk</option>
                                    @foreach ($produk as $item)
                                        <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}">
                                            {{ $item->nama_produk }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" class="form-control harga" name="products[0][harga]" readonly></td>
                            <td><input type="number" class="form-control jumlah bg-white text-dark" name="products[0][jumlah]" min="1" required oninput="updateSubtotal(this)"></td>
                            <td><input type="text" class="form-control subtotal" name="products[0][subtotal]" readonly></td>
                            <td><button type="button" class="btn btn-primary" onclick="addProductRow()">Tambah</button></td>
                        </tr>
                    </tbody>
                </table>

                <div class="form-floating mb-3">
                    <input type="number" class="form-control bg-white text-dark" id="total_bayar" name="bayar" placeholder="Masukkan Total Bayar">
                    <label for="bayar">Bayar</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="kembali" name="kembali" readonly placeholder="Masukkan Total kembali">
                    <label for="kembali">Kembalian</label>
                </div>

                <div class="form-floating mb-3">
                    <input readonly type="number" class="form-control" id="total" name="total_harga" placeholder="Masukkan Total total_harga">
                    <label for="total_harga">Total Harga</label>
                </div>

                <a href="/penjualan" class="btn btn-primary">Kembali</a>
                <button id="btnSubmit" class="btn btn-success" type="submit" disabled>Kirim</button>
            </div>
        </form>
    </div>
</div>

<script>
    function addProductRow() {
        var table = document.getElementById("productRows");
        var rowCount = table.rows.length;
        var row = table.insertRow(rowCount);

        row.innerHTML = `
            <td>
                <select class="form-control" name="products[${rowCount}][id_produk]" required onchange="updateHarga(this)">
                    <option value="">Pilih Produk</option>
                    @foreach ($produk as $item)
                        <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}">
                            {{ $item->nama_produk }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" class="form-control harga" name="products[${rowCount}][harga]" readonly></td>
            <td><input type="number" class="form-control jumlah bg-white text-dark" name="products[${rowCount}][jumlah]" min="1" required oninput="updateSubtotal(this)"></td>
            <td><input type="text" class="form-control subtotal" name="products[${rowCount}][subtotal]" readonly></td>
            <td><button type="button" class="btn btn-danger" onclick="removeProductRow(this)">Hapus</button></td>
        `;
    }

    function updateHarga(select) {
        var harga = select.options[select.selectedIndex].getAttribute('data-harga');
        var stok = select.options[select.selectedIndex].getAttribute('data-stok');
        var row = select.closest('tr');

        row.querySelector('.harga').value = harga;

        // Set max jumlah sesuai stok
        var jumlahInput = row.querySelector('.jumlah');
        jumlahInput.setAttribute('max', stok);
        jumlahInput.setAttribute('data-stok', stok);

        updateSubtotal(jumlahInput);
    }

    function updateSubtotal(input) {
        var row = input.closest('tr');
        var harga = parseFloat(row.querySelector('.harga').value) || 0;
        var jumlah = parseInt(input.value) || 0;
        var stok = parseInt(input.getAttribute('data-stok')) || 0;

        if (jumlah > stok) {
            alert('Jumlah melebihi stok yang tersedia (' + stok + ')');
            input.value = stok;
            jumlah = stok;
        }

        var subtotal = harga * jumlah;
        row.querySelector('.subtotal').value = subtotal;
        updateTotal();
    }

    function updateTotal() {
        var total = 0;
        document.querySelectorAll('.subtotal').forEach(function (subtotalInput) {
            total += parseFloat(subtotalInput.value) || 0;
        });

        document.getElementById('total').value = total;
        updateKembalian();
    }

    function removeProductRow(button) {
        var row = button.closest('tr');
        row.remove();
        updateTotal();
    }

    document.getElementById('total_bayar').addEventListener('input', updateKembalian);

    function updateKembalian() {
        var bayar = parseFloat(document.getElementById('total_bayar').value) || 0;
        var total = parseFloat(document.getElementById('total').value) || 0;
        var kembali = bayar - total;
        document.getElementById('kembali').value = kembali >= 0 ? kembali : 0;

        var btnSubmit = document.getElementById('btnSubmit');
        btnSubmit.disabled = !(bayar >= total && total > 0);
    }
</script>

@endsection
