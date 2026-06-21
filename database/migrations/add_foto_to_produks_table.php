<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /* Run the migrations */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {

            // Tambah kategori
            if (!Schema::hasColumn('produks', 'kategori')) {
                $table->string('kategori')->nullable()->after('nama_produk');
            }

            // Tambah foto
            if (!Schema::hasColumn('produks', 'foto')) {
                $table->string('foto')->nullable()->after('stok');
            }

        });
    }

    /* Reverse the migrations */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {

            if (Schema::hasColumn('produks', 'kategori')) {
                $table->dropColumn('kategori');
            }

            if (Schema::hasColumn('produks', 'foto')) {
                $table->dropColumn('foto');
            }

        });
    }
};