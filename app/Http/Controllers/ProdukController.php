<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index() {
        $produk = Produk::all();
        return view('produk', compact('produk'));
    }

    public function store(Request $request) {
        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('produk', 'public');
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'harga_beli'  => $request->harga_beli ?? 0,
            'stok'        => $request->stok,
            'foto'        => $foto
        ]);

        return back();
    }

        public function update(Request $request, $id) {
        $produk = Produk::find($id);

        $data = [
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'harga_beli'  => $request->harga_beli ?? $produk->harga_beli,
            'stok'        => $request->stok,
        ];

        if ($request->hasFile('foto')) {
            // Hapus foto lama kalau ada
            if ($produk->foto) {
                \Storage::disk('public')->delete($produk->foto);
            }

            // Simpan foto baru — terima semua format (jpg, png, jpeg, webp, dll)
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);

        return back();
    }
    
    public function destroy($id) {
        Produk::destroy($id);
        return back();
    }
}