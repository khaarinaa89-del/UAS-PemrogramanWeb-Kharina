<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->string('kategori');
            $table->integer('jumlah_stok');
            $table->string('kondisi');
            $table->string('lokasi');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn([
                'kode_barang',
                'nama_barang',
                'kategori',
                'jumlah_stok',
                'kondisi',
                'lokasi',
            ]);
        });
    }
};