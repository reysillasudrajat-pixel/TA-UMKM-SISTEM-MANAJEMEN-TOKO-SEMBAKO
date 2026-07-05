<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keuangan;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai ?? today()->format('Y-m-d');
        $tanggalAkhir = $request->tanggal_akhir ?? today()->format('Y-m-d');

        // Pemasukan & pengeluaran dari tabel keuangans
        $pemasukan = Keuangan::where('tipe', 'pemasukan')
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal', 'desc')
            ->get();

        $pengeluaran = Keuangan::where('tipe', 'pengeluaran')
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPemasukan  = $pemasukan->sum('nominal');
        $totalPengeluaran = $pengeluaran->sum('nominal');

        // Pemasukan dari transaksi penjualan
        $pemasukanPenjualan = Transaksi::whereBetween(
                DB::raw('DATE(created_at)'), [$tanggalMulai, $tanggalAkhir]
            )->sum('total_harga');

        $totalPemasukanSemua = $totalPemasukan + $pemasukanPenjualan;
        $saldo = $totalPemasukanSemua - $totalPengeluaran;

        // Laporan penjualan barang
        $laporanBarang = DetailTransaksi::select(
                'produk_id',
                DB::raw('SUM(jumlah) as total_keluar'),
                DB::raw('SUM(subtotal) as total_pendapatan'),
                DB::raw('COUNT(DISTINCT transaksi_id) as jumlah_transaksi')
            )
            ->groupBy('produk_id')
            ->with('produk')
            ->whereIn('transaksi_id', function($q) use ($tanggalMulai, $tanggalAkhir) {
                $q->select('id')->from('transaksis')
                  ->whereBetween(DB::raw('DATE(created_at)'), [$tanggalMulai, $tanggalAkhir]);
            })
            ->get();

        foreach ($laporanBarang as $b) {
            if ($b->produk) {
                $b->keuntungan = ($b->produk->harga - ($b->produk->harga_beli ?? 0)) * $b->total_keluar;
            } else {
                $b->keuntungan = 0;
            }
        }

        // Manajemen stok
        $manajemenStok = Produk::with('detailTransaksi')->orderBy('kategori')->get();

        // Rekap mingguan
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

        return view('keuangan', compact(
            'pemasukan', 'pengeluaran',
            'totalPemasukan', 'totalPengeluaran',
            'pemasukanPenjualan', 'totalPemasukanSemua', 'saldo',
            'tanggalMulai', 'tanggalAkhir',
            'laporanBarang', 'manajemenStok', 'rekapMinggu'
        ));
    }

    public function store(Request $request)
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

    public function destroy($id)
    {
        Keuangan::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }

    public function download(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai ?? today()->format('Y-m-d');
        $tanggalAkhir = $request->tanggal_akhir ?? today()->format('Y-m-d');

        $pemasukan = Keuangan::where('tipe', 'pemasukan')
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal')->get();

        $pengeluaran = Keuangan::where('tipe', 'pengeluaran')
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal')->get();

        $totalPemasukan   = $pemasukan->sum('nominal');
        $totalPengeluaran = $pengeluaran->sum('nominal');

        $pemasukanPenjualan = Transaksi::whereBetween(
                DB::raw('DATE(created_at)'), [$tanggalMulai, $tanggalAkhir]
            )->sum('total_harga');

        $totalPemasukanSemua = $totalPemasukan + $pemasukanPenjualan;
        $saldo = $totalPemasukanSemua - $totalPengeluaran;

        $pdf = Pdf::loadView('keuangan-pdf', compact(
            'pemasukan', 'pengeluaran',
            'totalPemasukan', 'totalPengeluaran',
            'pemasukanPenjualan', 'totalPemasukanSemua', 'saldo',
            'tanggalMulai', 'tanggalAkhir'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-keuangan-' . $tanggalMulai . '-sd-' . $tanggalAkhir . '.pdf');
    }
}