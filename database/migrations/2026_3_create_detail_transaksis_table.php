<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();

            // FOREIGN KEY
            $table->unsignedBigInteger('transaksi_id');
            $table->unsignedBigInteger('produk_id');

            // DATA
            $table->integer('jumlah');
            $table->integer('subtotal');

            $table->timestamps();

            // RELASI KE TABEL LAIN (FIX SESUAI DB KAMU)
            $table->foreign('transaksi_id')
                  ->references('id')->on('transaksis')
                  ->onDelete('cascade');

            $table->foreign('produk_id')
                  ->references('id')->on('produks')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};