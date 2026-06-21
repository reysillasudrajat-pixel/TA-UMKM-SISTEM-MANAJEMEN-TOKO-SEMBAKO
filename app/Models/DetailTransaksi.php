<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'jumlah',
        'subtotal'
    ];

    // RELASI KE PRODUK
    public function produk(){
        return $this->belongsTo(\App\Models\Produk::class);
    }

    // RELASI KE TRANSAKSI
    public function transaksi(){
        return $this->belongsTo(\App\Models\Transaksi::class);
    }
}