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
        Schema::create('stok_barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->foreignId('id_admin')->constrained('admin', 'id_admin')->restrictOnDelete();
            $table->string('nama_barang', 150);
            $table->string('kategori', 50)->default('Profil Aluminium');
            $table->text('deskripsi');
            $table->integer('jumlah_stok');
            $table->string('satuan', 20);
            $table->decimal('harga_satuan', 12, 2);
            $table->string('gambar', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_barang');
    }
};
