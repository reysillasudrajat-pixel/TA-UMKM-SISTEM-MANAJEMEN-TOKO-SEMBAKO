<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller {

    public function index() {
        $produk = Produk::all();
        return view('transaksi', compact('produk'));
    }

    public function store(Request $request)
    {
        // VALIDASI
        if ($request->bayar < $request->total) {
            return back()->with('error', 'Uang kurang!');
        }

        // SIMPAN TRANSAKSI
        $transaksi = Transaksi::create([
            'user_id'     => auth()->id(),
            'total_harga' => $request->total,
            'bayar'       => $request->bayar,
            'kembalian'   => $request->bayar - $request->total,
        ]);

        // SIMPAN DETAIL
        $items = json_decode($request->items, true);

        foreach ($items as $item) {
            $produk = Produk::find($item['id']);

            if ($produk) {
                \App\Models\DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $produk->id,
                    'jumlah'       => $item['qty'],
                    'subtotal'     => $item['qty'] * $produk->harga,
                ]);

                // KURANGI STOK
                $produk->stok -= $item['qty'];
                $produk->save();
            }
        }

        // REDIRECT KE STRUK
        return redirect()->route('struk', $transaksi->id);
    }

    // HALAMAN STRUK
    public function struk($id) {
        $transaksi = Transaksi::with('detailTransaksi.produk')->find($id);
        return view('struk', compact('transaksi'));
    }

    // DOWNLOAD PDF
    public function downloadPdf($id) {
    $transaksi = Transaksi::with('detailTransaksi.produk')->find($id);
    $pdf = Pdf::loadView('struk-pdf', compact('transaksi'))
              ->setPaper([0, 0, 226, 800], 'portrait')
              ->setOption('isHtml5ParserEnabled', true)
              ->setOption('isRemoteEnabled', false);
    return $pdf->download('struk-TRX-' . str_pad($id, 4, '0', STR_PAD_LEFT) . '.pdf');
}

}