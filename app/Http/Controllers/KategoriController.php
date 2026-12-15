<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = [
            'Elektronik',
            'Peralatan Kantor',
            'Perlengkapan Laboratorium',
            'Furniture'
        ];

        return view('kategori.index', compact('kategoris'));
    }
}
