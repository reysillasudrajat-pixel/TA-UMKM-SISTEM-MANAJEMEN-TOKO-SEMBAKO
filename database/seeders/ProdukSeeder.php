<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::create([
            'nama_produk' => 'Indomie Goreng',
            'harga' => 3500,
            'stok' => 100
        ]);

        Produk::create([
            'nama_produk' => 'Aqua Botol',
            'harga' => 4000,
            'stok' => 80
        ]);

        Produk::create([
            'nama_produk' => 'Teh Pucuk',
            'harga' => 5000,
            'stok' => 60
        ]);

        Produk::create([
            'nama_produk' => 'Roti Coklat',
            'harga' => 7000,
            'stok' => 50
        ]);

        Produk::create([
            'nama_produk' => 'Susu Ultra',
            'harga' => 8000,
            'stok' => 40
        ]);
    }
}

