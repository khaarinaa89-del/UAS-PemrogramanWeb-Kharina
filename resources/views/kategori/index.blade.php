
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kategori Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Daftar Kategori Barang</h2>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Kategori Inventaris
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategoris as $kategori)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kategori }}</td>
                        </tr>
                    @endforeach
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
