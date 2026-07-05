<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model {
    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'harga_beli',
        'stok',
        'foto'
    ];
    public function detailTransaksi() {
    return $this->hasMany(\App\Models\DetailTransaksi::class, 'produk_id');
    }
}