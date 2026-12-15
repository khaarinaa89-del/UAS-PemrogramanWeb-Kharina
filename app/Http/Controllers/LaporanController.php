<?php
namespace App\Http\Controllers;

use App\Models\Barang;

class LaporanController extends Controller
{
    public function index()
    {
        // Menghitung total jenis barang
        $totalBarang = Barang::count();

        // Menghitung total seluruh stok
        $totalStok = Barang::sum('jumlah_stok');

        // Mengambil semua data barang
        $barangs = Barang::all();

        // Menghitung status stok
        $stokAman = 0;
        $stokMenipis = 0;
        $stokHabis = 0;

        foreach ($barangs as $barang) {
            if ($barang->jumlah_stok == 0) {
                $stokHabis++;
            } elseif ($barang->jumlah_stok <= 5) {
                $stokMenipis++;
            } else {
                $stokAman++;
            }
        }

        // Menampilkan halaman laporan
        return view('laporan.index', compact(
            'totalBarang',
            'totalStok',
            'stokAman',
            'stokMenipis',
            'stokHabis'
        ));
    }
}
