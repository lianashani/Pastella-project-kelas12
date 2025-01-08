<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Bungeo-ppang</title>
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
    <style>
        @media print{
            .btn{
                display:  ;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid pt-4 px-4">
        <br>
        <div class="btn">
            <a style="display: inline-block;" href="javascript:print()" class="btn btn-success">Cetak Laporan</a>
             </div>
             <br>
        <div class="bg-secondary text-center rounded p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="mb-0">Laporan Bungeo-ppang</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-dark" id="table1">
                    <thead>
                        <tr class="text-white">
                            <th scope="col">No</th>
                            <th scope="col">User</th>
                            <th scope="col">Atas Nama</th>
                            <th scope="col">Total Harga</th>
                            <th scope="col">Bayar</th>
                            <th scope="col">Kembalian</th>
                            <th scope="col">Opsi Makanan</th>
                            <th scope="col">Tanggal Penjualan</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $penjualan as $penjualan )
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
</body>

</html>
