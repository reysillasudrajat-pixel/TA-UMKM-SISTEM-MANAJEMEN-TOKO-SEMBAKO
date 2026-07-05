<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'user_id',
        'total_harga',
        'bayar',
        'kembalian'
    ];

    /* RELASI KE DETAIL TRANSAKSI */
    public function detailTransaksi() {
        return $this->hasMany(\App\Models\DetailTransaksi::class);
    }

    /* RELASI KE USER (KASIR YANG MELAYANI) */
    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    /* FORMAT RUPIAH OTOMATIS */
    public function getTotalHargaFormatAttribute() {
        return "Rp " . number_format($this->total_harga, 0, ',', '.');
    }

    public function getBayarFormatAttribute() {
        return "Rp " . number_format($this->bayar, 0, ',', '.');
    }

    public function getKembalianFormatAttribute() {
        return "Rp " . number_format($this->kembalian, 0, ',', '.');
    }

    /* FILTER BERDASARKAN TANGGAL */
    public function scopeFilterTanggal($query, $tanggal){
        if ($tanggal) {
            return $query->whereDate('created_at', $tanggal);
        }
    }
}