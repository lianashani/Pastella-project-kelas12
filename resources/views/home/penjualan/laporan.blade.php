<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pastella - Laporan Penjualan</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- CSS -->
    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid pt-4 px-4">
        <div class="no-print mb-3">
            <h3>Laporan Penjualan</h3>

            <!-- Filter Form -->
            <form method="GET" action="{{ route('penjualan.laporan') }}">
                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="filter" class="form-control" onchange="toggleDateInputs(this.value)">
                            <option disabled selected>Pilih Filter</option>
                            <option value="weekly" {{ request('filter') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                            <option value="monthly" {{ request('filter') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                            <option value="custom" {{ request('filter') == 'custom' ? 'selected' : '' }}>Rentang Waktu</option>
                        </select>
                    </div>

                    <!-- 1 input tanggal untuk rentang waktu -->
                    <div class="col-md-3" id="startDateInput" style="display: none;">
                        <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}" placeholder="Dari Tanggal">
                    </div>

                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Filter</button>
                        <a href="{{ route('penjualan.laporan') }}" class="btn btn-secondary">Reset</a>
                        <button type="button" onclick="window.print()" class="btn btn-success"><i class="bi bi-printer"></i> Cetak</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-secondary text-center rounded p-4">
            <div class="table-responsive">
                <table class="table table-dark table-bordered">
                    <thead class="text-white">
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Atas Nama</th>
                            <th>Total Harga</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualan as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->user->name }}</td>
                                <td>{{ $p->atas_nama }}</td>
                                <td>Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($p->bayar, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($p->kembali, 0, ',', '.') }}</td>
                                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Show/hide date input for custom filter
        function toggleDateInputs(value) {
            const startInput = document.getElementById('startDateInput');
            if (value === 'custom') {
                startInput.style.display = 'block';
            } else {
                startInput.style.display = 'none';
            }
        }

        // Initial check on page load
        window.onload = function () {
            const selected = "{{ request('filter') }}";
            if (selected === 'custom') {
                toggleDateInputs('custom');
            }
        };
    </script>
</body>

</html>
