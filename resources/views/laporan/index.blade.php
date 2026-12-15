
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Laporan Inventaris Barang</h2>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h5>Total Jenis Barang</h5>
                    <h2>{{ $totalBarang }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5>Total Seluruh Stok</h5>
                    <h2>{{ $totalStok }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            Ringkasan Status Stok
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Status Stok</th>
                        <th>Jumlah Barang</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Aman</td>
                        <td>{{ $stokAman }}</td>
                    </tr>
                    <tr>
                        <td>Menipis</td>
                        <td>{{ $stokMenipis }}</td>
                    </tr>
                    <tr>
                        <td>Habis</td>
                        <td>{{ $stokHabis }}</td>
                    </tr>
                </tbody>
            </table>

            <a href="{{ url('/barang') }}" class="btn btn-secondary">
                Kembali ke Data Barang
            </a>
        </div>
    </div>
</div>

</body>
</html>
