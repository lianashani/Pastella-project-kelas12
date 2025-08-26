<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Pastella Receipt</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Roboto Mono', monospace;
            display: flex;
            justify-content: center;
            padding: 20px;
        }
        .receipt {
            width: 340px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .heading {
            text-align: center;
            margin-bottom: 10px;
        }
        .heading h4 {
            margin: 0;
            font-weight: 700;
            font-size: 20px;
            color: #333;
        }
        .heading p {
            font-size: 13px;
            margin: 0;
            color: #777;
        }
        .line {
            border-top: 1px dashed #999;
            margin: 10px 0;
        }
        .info {
            font-size: 13px;
            margin-bottom: 5px;
            color: #444;
        }
        table {
            width: 100%;
            font-size: 13px;
            border-collapse: collapse;
        }
        table td {
            padding: 4px 0;
        }
        table td:first-child {
            text-align: left;
        }
        table td:last-child {
            text-align: right;
        }
        .total-section {
            font-weight: 700;
            font-size: 14px;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>
<body>

    <div class="receipt">
        <div class="heading">
            <h4>Pastella</h4>
            <p>Jl. Suka - Suka</p>
        </div>

        <div class="line"></div>
        <div class="info">Waktu : {{$penjualan->created_at}}</div>
        <div class="info">Kasir : {{$penjualan->user->name}}</div>
        <div class="info">Pelanggan : {{$penjualan->atas_nama}}</div>
        <div class="info">Opsi Makan : {{$penjualan->opsi_makanan}}</div>

        <div class="line"></div>
        <p><strong>Produk Pesanan</strong></p>
        <table>
            @foreach ($detailpenjualan as $dp)
            <tr>
                <td>x{{$dp->jumlah}} {{$dp->produk->nama_produk}}</td>
                <td>{{ number_format($dp->produk->harga,0,',','.') }}</td>
            </tr>
            @endforeach
        </table>

        <div class="line"></div>
        <table class="total-section">
            <tr>
                <td>Total Harga</td>
                <td>{{ number_format($penjualan->total_harga,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Bayar</td>
                <td>{{ number_format($penjualan->bayar,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td>{{ number_format($penjualan->kembali,0,',','.') }}</td>
            </tr>
        </table>

        <div class="line"></div>
        <div class="footer">
            <p>Terima Kasih! 🙏</p>
            <p>{{$penjualan->atas_nama}}</p>
        </div>
    </div>

</body>
</html>
