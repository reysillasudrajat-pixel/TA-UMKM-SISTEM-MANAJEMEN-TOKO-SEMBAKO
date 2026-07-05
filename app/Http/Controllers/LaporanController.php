<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Keuangan;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;
        $kategori     = $request->kategori;

        // Filter keuangan — default hari ini
        $keuanganMulai = $request->keuangan_mulai ?? today()->format('Y-m-d');
        $keuanganAkhir = $request->keuangan_akhir ?? today()->format('Y-m-d');

        // Query transaksi dengan Eager Loading
        $queryTransaksi = Transaksi::with(['detailTransaksi.produk']);
        if ($tanggalMulai) $queryTransaksi->whereDate('created_at', '>=', $tanggalMulai);
        if ($tanggalAkhir) $queryTransaksi->whereDate('created_at', '<=', $tanggalAkhir);

        $transaksi       = $queryTransaksi->latest()->get();
        $totalPendapatan = $transaksi->sum('total_harga');
        $jumlahTransaksi = $transaksi->count();

        // Laporan per produk
        $laporanQuery = DetailTransaksi::select(
                'produk_id',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->groupBy('produk_id')
            ->with('produk');

        if ($tanggalMulai || $tanggalAkhir) {
            $laporanQuery->whereIn('transaksi_id', function ($q) use ($tanggalMulai, $tanggalAkhir) {
                $q->select('id')->from('transaksis');
                if ($tanggalMulai) $q->whereDate('created_at', '>=', $tanggalMulai);
                if ($tanggalAkhir) $q->whereDate('created_at', '<=', $tanggalAkhir);
            });
        }

        if ($kategori) {
            $laporanQuery->whereHas('produk', fn($q) => $q->where('kategori', $kategori));
        }

        $laporanProduk = $laporanQuery->get();

        $totalKeuntungan = 0;
        foreach ($laporanProduk as $l) {
            if ($l->produk) {
                $profit        = ($l->produk->harga - ($l->produk->harga_beli ?? 0)) * $l->total_terjual;
                $l->keuntungan = $profit;
                $totalKeuntungan += $profit;
            } else {
                $l->keuntungan = 0;
            }
        }

        // REKAP HARI INI
        $laporanHariIni = DetailTransaksi::select(
                'produk_id',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->groupBy('produk_id')
            ->with('produk')
            ->whereIn('transaksi_id', function ($q) {
                $q->select('id')->from('transaksis')
                  ->whereDate('created_at', today());
            })
            ->get();

        foreach ($laporanHariIni as $h) {
            if ($h->produk) {
                $h->keuntungan = ($h->produk->harga - ($h->produk->harga_beli ?? 0)) * $h->total_terjual;
            } else {
                $h->keuntungan = 0;
            }
        }

        // REKAP MINGGU INI
        $rekapMinggu = Transaksi::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total_harga) as pendapatan_hari')
            )
            ->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        foreach ($rekapMinggu as $r) {
            $keuntunganHari = DetailTransaksi::join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
                ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
                ->whereDate('transaksis.created_at', $r->tanggal)
                ->selectRaw('SUM((produks.harga - produks.harga_beli) * detail_transaksis.jumlah) as keuntungan')
                ->value('keuntungan');
            $r->keuntungan_hari = $keuntunganHari ?? 0;
        }

        $kategoriList = Produk::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        $chartData = Transaksi::select(
                DB::raw('DATE(transaksis.created_at) as tanggal'),
                DB::raw('SUM(transaksis.total_harga) as total'),
                DB::raw('COUNT(DISTINCT transaksis.id) as jumlah'),
                DB::raw('SUM((produks.harga - produks.harga_beli) * detail_transaksis.jumlah) as keuntungan')
            )
            ->join('detail_transaksis', 'transaksis.id', '=', 'detail_transaksis.transaksi_id')
            ->join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
            ->where('transaksis.created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // LAPORAN PENJUALAN BARANG
        $laporanBarang = DetailTransaksi::select(
                'produk_id',
                DB::raw('SUM(jumlah) as total_keluar'),
                DB::raw('SUM(subtotal) as total_pendapatan'),
                DB::raw('COUNT(DISTINCT transaksi_id) as jumlah_transaksi')
            )
            ->groupBy('produk_id')
            ->with('produk')
            ->when($tanggalMulai, fn($q) => $q->whereIn('transaksi_id', function($sq) use ($tanggalMulai) {
                $sq->select('id')->from('transaksis')->whereDate('created_at', '>=', $tanggalMulai);
            }))
            ->when($tanggalAkhir, fn($q) => $q->whereIn('transaksi_id', function($sq) use ($tanggalAkhir) {
                $sq->select('id')->from('transaksis')->whereDate('created_at', '<=', $tanggalAkhir);
            }))
            ->get();

        foreach ($laporanBarang as $b) {
            if ($b->produk) {
                $b->keuntungan = ($b->produk->harga - ($b->produk->harga_beli ?? 0)) * $b->total_keluar;
            } else {
                $b->keuntungan = 0;
            }
        }

        // MANAJEMEN STOK
        $manajemenStok = Produk::with('detailTransaksi')->orderBy('kategori')->get();

        // ── KEUANGAN ─────────────────────────────────────────────────────────
        $pemasukan = Keuangan::where('tipe', 'pemasukan')
            ->whereBetween('tanggal', [$keuanganMulai, $keuanganAkhir])
            ->orderBy('tanggal', 'desc')->get();

        $pengeluaran = Keuangan::where('tipe', 'pengeluaran')
            ->whereBetween('tanggal', [$keuanganMulai, $keuanganAkhir])
            ->orderBy('tanggal', 'desc')->get();

        $totalPemasukan   = $pemasukan->sum('nominal');
        $totalPengeluaran = $pengeluaran->sum('nominal');

        $pemasukanPenjualan = Transaksi::whereBetween(
                DB::raw('DATE(created_at)'), [$keuanganMulai, $keuanganAkhir]
            )->sum('total_harga');
            
        // Transaksi penjualan untuk ditampilkan di tabel pemasukan
        $transaksiPemasukan = Transaksi::whereBetween(
                DB::raw('DATE(created_at)'), [$keuanganMulai, $keuanganAkhir]
            )
            ->orderBy('created_at', 'desc')
            ->get();

        $jumlahTransaksiPenjualan = $transaksiPemasukan->count();
            
        $totalPemasukanSemua = $totalPemasukan + $pemasukanPenjualan;
        $saldo = $totalPemasukanSemua - $totalPengeluaran;

        return view('laporan', compact(
            'transaksi', 'totalPendapatan', 'jumlahTransaksi',
            'laporanProduk', 'totalKeuntungan', 'kategoriList',
            'chartData', 'tanggalMulai', 'tanggalAkhir', 'kategori',
            'laporanHariIni', 'rekapMinggu',
            'laporanBarang', 'manajemenStok',
            'pemasukan', 'pengeluaran',
            'totalPemasukan', 'totalPengeluaran',
            'pemasukanPenjualan', 'transaksiPemasukan', 'totalPemasukanSemua', 'saldo',
            'keuanganMulai', 'keuanganAkhir',
            'jumlahTransaksiPenjualan'
        ));
    }

    public function updateKeuangan(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required|string|max:100',
            'nominal'  => 'required|integer|min:1',
            'tanggal'  => 'required|date',
            'catatan'  => 'nullable|string',
        ]);

        Keuangan::findOrFail($id)->update(
            $request->only('kategori', 'nominal', 'tanggal', 'catatan')
        );

        return back()->with('success', 'Data berhasil diperbarui!');
    }

    public function storeKeuangan(Request $request)
    {
        $request->validate([
            'tipe'     => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'nominal'  => 'required|integer|min:1',
            'tanggal'  => 'required|date',
            'catatan'  => 'nullable|string',
        ]);

        Keuangan::create($request->only('tipe', 'kategori', 'nominal', 'tanggal', 'catatan'));

        return back()->with('success', ucfirst($request->tipe) . ' berhasil ditambahkan!');
    }

    public function deleteKeuangan($id)
    {
        Keuangan::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }

    public function download(Request $request)
    {
        $keuanganMulai = $request->keuangan_mulai ?? today()->startOfMonth()->format('Y-m-d');
        $keuanganAkhir = $request->keuangan_akhir ?? today()->format('Y-m-d');

        $pemasukan = Keuangan::where('tipe', 'pemasukan')
            ->whereBetween('tanggal', [$keuanganMulai, $keuanganAkhir])
            ->orderBy('tanggal')->get();

        $pengeluaran = Keuangan::where('tipe', 'pengeluaran')
            ->whereBetween('tanggal', [$keuanganMulai, $keuanganAkhir])
            ->orderBy('tanggal')->get();

        $totalPemasukan   = $pemasukan->sum('nominal');
        $totalPengeluaran = $pengeluaran->sum('nominal');

        $pemasukanPenjualan = Transaksi::whereBetween(
            DB::raw('DATE(created_at)'), [$keuanganMulai, $keuanganAkhir]
        )->sum('total_harga');

        $jumlahTransaksiPenjualan = Transaksi::whereBetween(
            DB::raw('DATE(created_at)'), [$keuanganMulai, $keuanganAkhir]
        )->count();

        $totalPemasukanSemua = $totalPemasukan + $pemasukanPenjualan;
        $saldo = $totalPemasukanSemua - $totalPengeluaran;

        $data = compact(
            'pemasukan', 'pengeluaran',
            'totalPemasukan', 'totalPengeluaran',
            'pemasukanPenjualan', 'jumlahTransaksiPenjualan',
            'totalPemasukanSemua', 'saldo',
            'keuanganMulai', 'keuanganAkhir'
        );

        $pdf = PDF::loadView('laporan-keuangan-pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download('laporan-keuangan-pdf' . $keuanganMulai . '-sd-' . $keuanganAkhir . '.pdf');
        }
    }