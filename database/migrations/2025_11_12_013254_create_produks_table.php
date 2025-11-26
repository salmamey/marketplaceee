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
        Schema::create('produks', function (Blueprint $table) {
            $table->id(); // id produk
            $table->string('nama_produk');

            // RELASI KE TABEL KATEGORIS
            $table->unsignedBigInteger('id_kategori');
            $table->foreign('id_kategori')
                  ->references('id_kategori')
                  ->on('kategoris')
                  ->onDelete('cascade');

            $table->integer('harga');
            $table->integer('stok');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_upload')->nullable();

            // RELASI KE TABEL TOKOS
            $table->unsignedBigInteger('id_toko');
            $table->foreign('id_toko')
                  ->references('id')
                  ->on('tokos')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
