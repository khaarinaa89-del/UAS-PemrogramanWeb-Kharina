<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
{
    $barangs = Barang::all();

    foreach ($barangs as $barang) {

        // Menentukan status stok
        if ($barang->jumlah_stok == 0) {
            $barang->status_stok = 'Habis';
        } elseif ($barang->jumlah_stok <= 5) {
            $barang->status_stok = 'Menipis';
        } else {
            $barang->status_stok = 'Aman';
        }

        // Menentukan keterangan kondisi barang
        switch ($barang->kondisi) {
            case 'Baik':
                $barang->keterangan = 'Layak digunakan';
                break;

            case 'Rusak Ringan':
                $barang->keterangan = 'Perlu perbaikan';
                break;

            case 'Rusak Berat':
                $barang->keterangan = 'Tidak layak digunakan';
                break;

            default:
                $barang->keterangan = 'Kondisi tidak diketahui';
                break;
        }
    }

    return view('barang.index', compact('barangs'));
}

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required',
            'lokasi' => 'required',
        ]);

        Barang::create($request->all());

        return redirect('/barang')
            ->with('success', 'Data barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $id,
            'nama_barang' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required',
            'lokasi' => 'required',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return redirect('/barang')
            ->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect('/barang')
            ->with('success', 'Data barang berhasil dihapus!');
    }
}