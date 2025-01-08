@extends('layouts.master')
@section('title', 'dashboard')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">Detail penjualan</h2>
        </div>
        <form action="/penjualan/{{$penjualan->id}}/addDetail" method="POST">
            @csrf
        <div class="table-responsive">
            <table class="table table-dark" id="table1" id="productTable">
                <thead>
                    <tr class="text-white">
                        <th scope="col">Id Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">SubTotal</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productRows" >
                    <tr>
                        <td>
                            <select class="form-control" name="products[0][id_produk]" id="id_produk"  onchange="updateHarga(this)" required >
                                <option value="">Pilih Produk</option>
                                @foreach ($produk as $item)
                                <option value="{{ $item->id }}" data-harga="{{ $item->harga }}">{{ $item->nama_produk }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" class="form-control harga" name="products[0][harga]" id="harga" ></td>
                        <td><input type="number" class="form-control jumlah" name="products[0][jumlah]" min="1" id="jumlah" required  oninput="updateSubtotal(this)" ></td>
                        <td><input type="text" class="form-control subtotal" name="products[0][subtotal]" id="subtotal" ></td>
                        <td><button type="button" class="btn btn-primary" onclick="addProductRow()" >Tambah</button></td >
                    </tr>
                </tbody>
            </table>

            <div class="form-floating mb-3">
                <input  type="number" class="form-control" id="total_bayar" name="bayar" 
                    placeholder="Masukkan Total Bayar">
                <label for="bayar">Bayar</label>
            </div>

            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="kembali" name="kembali"
                    placeholder="Masukkan Total kembali">
                <label for="kembali">Kembalian</label>
            </div>

            <div class="form-floating mb-3">
                <input readonly type="number" class="form-control" id="total" name="total_harga"
                    placeholder="Masukkan Total total_harga">
                <label for="total_harga">Total Harga</label>
            </div>

            <a href="/penjualan" class="btn btn-primary">Kembali</a>
            <button class="btn btn-success" type="submit">Kirim</button>

        </div>
    </form>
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
                    <option value="{{ $item->id }}" data-harga="{{ $item->harga }}">{{ $item->nama_produk }}</option>
                @endforeach
            </select>
        </td>
        <td><input type="text" class="form-control harga" name="products[${rowCount}][harga]" readonly></td>
        <td><input type="number" class="form-control jumlah" name="products[${rowCount}][jumlah]" min="1" required oninput="updateSubtotal(this)"></td>
        <td><input type="text" class="form-control subtotal" name="products[${rowCount}][subtotal]" readonly></td>
        <td><button type="button" class="btn btn-danger" onclick="removeProductRow(this)">Hapus</button></td>`;
    }

    function updateHarga(select) {
    var harga = select.options[select.selectedIndex].getAttribute('data-harga');
    var row = select.closest('tr');
    row.querySelector('.harga').value = harga;
    updateSubtotal(row.querySelector('.jumlah'));
    }


    function updateSubtotal(input) {
    var row = input.closest('tr');
    var harga = row.querySelector('.harga').value;
    var jumlah = input.value;
    var subtotal = harga * jumlah;
    row.querySelector('.subtotal').value = subtotal;
    updateTotal();
    }

    function updateTotal() {
    var total = 0;
    document.querySelectorAll('.subtotal').forEach(function(subtotalInput) {
        total += parseFloat(subtotalInput.value) || 0;
    });

    document.getElementById('total').value = total;
    
}

    function removeProductRow(button) {
    var row = button.closest('tr');
    row.remove();
    updateTotal();
}


    </script>



@endsection
