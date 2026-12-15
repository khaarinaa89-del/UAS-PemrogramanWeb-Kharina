
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Inventaris Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-2">Sistem Pengelolaan Inventaris Barang</h2>
    <p class="text-muted">Halaman Data Barang</p>

    {{-- Menu Navigasi --}}
    <div class="mb-4">
        <a href="{{ url('/barang') }}" class="btn btn-primary">
            Data Barang
        </a>

        <a href="{{ url('/kategori') }}" class="btn btn-success">
            Kategori
        </a>

        <a href="{{ url('/laporan') }}" class="btn btn-warning">
            Laporan
        </a>
    </div>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol Tambah --}}
    <div class="mb-3">
        <a href="{{ url('/barang/create') }}" class="btn btn-dark">
            + Tambah Barang
        </a>
    </div>

    {{-- Tabel Data Barang --}}
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Daftar Inventaris Barang
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah Stok</th>
                            <th>Status Stok</th>
                            <th>Kondisi</th>
                            <th>Keterangan</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangs as $barang)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $barang->kode_barang }}</td>

                                <td>{{ $barang->nama_barang }}</td>

                                <td>{{ $barang->kategori }}</td>

                                <td>{{ $barang->jumlah_stok }}</td>

                                <td>
                                    @if ($barang->jumlah_stok == 0)
                                        <span class="badge bg-danger">
                                            Habis
                                        </span>
                                    @elseif ($barang->jumlah_stok <= 5)
                                        <span class="badge bg-warning text-dark">
                                            Menipis
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Aman
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $barang->kondisi }}</td>

                                <td>{{ $barang->keterangan }}</td>

                                <td>{{ $barang->lokasi }}</td>

                                <td>
                                    <a href="{{ url('/barang/'.$barang->id.'/edit') }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ url('/barang/'.$barang->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-center">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
