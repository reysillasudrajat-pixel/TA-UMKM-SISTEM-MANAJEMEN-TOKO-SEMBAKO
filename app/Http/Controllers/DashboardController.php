<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {

    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'kasir') {
            abort(403);
        }

        $tanggal = $request->tanggal;

        // QUERY TRANSAKSI
        $query = Transaksi::query();
        if ($tanggal) {
            $query->whereDate('created_at', $tanggal);
        }

        $transaksi = $query->get();
        $total     = $transaksi->sum('total_harga');
        $jumlah    = $transaksi->count();

        $laporanQuery = DetailTransaksi::select(
                'produk_id',
                DB::raw('SUM(jumlah) as jumlah_barang'),
                DB::raw('COUNT(transaksi_id) as jumlah_transaksi'),
                DB::raw('SUM(subtotal) as pendapatan')
            )
            ->groupBy('produk_id')
            ->with('produk');

        if ($tanggal) {
            $laporanQuery->whereIn('transaksi_id', function($q) use ($tanggal) {
                $q->select('id')
                ->from('transaksis')
                ->whereDate('created_at', $tanggal);
            });
        }

        $laporan = $laporanQuery->get();

        $totalKeuntungan = 0;
        foreach ($laporan as $l) {
            if ($l->produk) {
                $hargaJual = $l->produk->harga;
                $hargaBeli = $l->produk->harga_beli ?? 0;
                $keuntunganPerProduk = ($hargaJual - $hargaBeli) * $l->jumlah_barang;
                $l->keuntungan = $keuntunganPerProduk;
                $totalKeuntungan += $keuntunganPerProduk;
            } else {
                $l->keuntungan = 0;
            }
        }

        // DATA STOK UNTUK NOTIFIKASI
        $stokMenipis = Produk::where('stok', '>', 0)->where('stok', '<=', 10)->get();
        $stokHabis   = Produk::where('stok', '<=', 0)->get();

        // ── DATA GRAFIK 30 HARI (3 grafik terpisah) ──────────────────────────
        $grafikData = Transaksi::select(
                DB::raw('DATE(transaksis.created_at) as tanggal'),
                DB::raw('COUNT(DISTINCT transaksis.id) as jumlah_transaksi'),
                DB::raw('SUM(transaksis.total_harga) as pendapatan'),
                DB::raw('SUM((produks.harga - produks.harga_beli) * detail_transaksis.jumlah) as keuntungan')
            )
            ->join('detail_transaksis', 'transaksis.id', '=', 'detail_transaksis.transaksi_id')
            ->join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
            ->where('transaksis.created_at', '>=', now()->subDays(29)->startOfDay())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('dashboard', compact(
            'total',
            'jumlah',
            'tanggal',
            'laporan',
            'totalKeuntungan',
            'stokMenipis',
            'stokHabis',
            'grafikData'
        ));
    }
}