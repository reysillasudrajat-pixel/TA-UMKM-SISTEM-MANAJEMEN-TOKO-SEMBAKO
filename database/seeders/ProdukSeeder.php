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
            'kategori'    => 'Makanan',
            'harga'       => 3500,
            'harga_beli'  => 2500,
            'stok'        => 100
        ]);

        Produk::create([
            'nama_produk' => 'Aqua Botol',
            'kategori'    => 'Minuman',
            'harga'       => 4000,
            'harga_beli'  => 2800,
            'stok'        => 80
        ]);

        Produk::create([
            'nama_produk' => 'Teh Pucuk',
            'kategori'    => 'Minuman',
            'harga'       => 5000,
            'harga_beli'  => 3500,
            'stok'        => 60
        ]);

        Produk::create([
            'nama_produk' => 'Roti Coklat',
            'kategori'    => 'Makanan',
            'harga'       => 7000,
            'harga_beli'  => 5000,
            'stok'        => 50
        ]);

        Produk::create([
            'nama_produk' => 'Susu Ultra',
            'kategori'    => 'Minuman',
            'harga'       => 8000,
            'harga_beli'  => 6000,
            'stok'        => 40
        ]);
    }
}