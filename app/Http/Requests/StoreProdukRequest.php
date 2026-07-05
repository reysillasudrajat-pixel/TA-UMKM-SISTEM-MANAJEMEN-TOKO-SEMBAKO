<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:100'],
            'kategori'    => ['required', 'string', 'max:50'],
            'harga'       => ['required', 'integer', 'min:0'],
            'harga_beli'  => ['nullable', 'integer', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max'      => 'Nama produk maksimal 100 karakter.',
            'kategori.required'    => 'Kategori wajib diisi.',
            'harga.required'       => 'Harga jual wajib diisi.',
            'harga.integer'        => 'Harga harus berupa angka.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus berupa angka.',
            'stok.min'             => 'Stok tidak boleh negatif.',
            'foto.image'           => 'File harus berupa gambar.',
            'foto.mimes'           => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max'             => 'Ukuran foto maksimal 2MB.',
        ];
    }
}