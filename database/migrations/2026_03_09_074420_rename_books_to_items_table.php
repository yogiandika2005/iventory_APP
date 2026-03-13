<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('books', 'items');
        Schema::table('items', function (Blueprint $table) {
            $table->renameColumn('judul', 'nama_barang');
            $table->renameColumn('penulis', 'kode_barang');
            $table->renameColumn('penerbit', 'kategori');
            $table->renameColumn('tahun_terbit', 'rak_simpan');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->renameColumn('book_id', 'item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->renameColumn('item_id', 'book_id');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->renameColumn('nama_barang', 'judul');
            $table->renameColumn('kode_barang', 'penulis');
            $table->renameColumn('kategori', 'penerbit');
            $table->renameColumn('rak_simpan', 'tahun_terbit');
        });
        Schema::rename('items', 'books');
    }
};
