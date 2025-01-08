<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Bungeo-ppang Receipt</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../../assets/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../../assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="../../assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../assets/lib/simple-datatables/style.css">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../../assets/css/style.css" rel="stylesheet">

</head>

<body>

    <div class="receipt">
        <div class="heading">
            <br>
            <center><h4 style="color: #6c7293" >Bungeo-ppang</h4>
            <p>Jl. Suka - suka</p> </center>

        <tr>
            <td>Waktu : {{$penjualan->created_at}} </td><br>
            <td >Kasir : {{$penjualan->user->name}}</td>
        </tr>
        <br>
        <tr>
            <td>Pelanggan : {{$penjualan->atas_nama}}</td>
        </tr>
        <div class="line"></div>

        <p>Opsi Makan : {{$penjualan->opsi_makanan}}</p>

        <div class="line"></div>
        <tr>
            <p>Produk Pesanan</p>     
            @foreach ($detailpenjualan as $dp)
            <table>
                <tr>
                    <td> x {{$dp->jumlah}} {{$dp->produk->nama_produk}} </td>
                    <td>{{$dp->produk->harga}}</td>
                </tr>
            </table>
            @endforeach
            
            <tr>
                <td>Total Harga : {{$penjualan->total_harga}}</td>
            </tr>
            <br>
            <tr>
                <td>Bayar : {{$penjualan->bayar}}</td>
            </tr>
            <br>
            <tr>
                <td>Kembalian : {{$penjualan->kembali}}</td>
            </tr>

        </tr>
        <tr>
            {{-- <td>Barang : {{$penjualan->detailpenjualan->stok}}</td> --}}
        </tr>



        <div class="line"></div>
        <center><p>Terima Kasih!
            <br>
            <td>{{$penjualan->atas_nama}}</td></p>
        </center>
        </div>
    </div>



</body>

</html>
