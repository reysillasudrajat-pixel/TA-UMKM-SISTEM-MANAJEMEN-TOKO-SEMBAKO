<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin', 'kasir']);
    }

    public function rules(): array
    {
        return [
            'total' => ['required', 'numeric', 'min:1'],
            'bayar' => ['required', 'numeric', 'min:0'],
            'items' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'total.required' => 'Total harga wajib ada.',
            'total.min'      => 'Total harga harus lebih dari 0.',
            'bayar.required' => 'Jumlah bayar wajib diisi.',
            'items.required' => 'Keranjang belanja kosong.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $bayar = (float) $this->input('bayar', 0);
            $total = (float) $this->input('total', 0);

            if ($bayar < $total) {
                $validator->errors()->add('bayar', 'Uang yang dibayarkan kurang dari total harga.');
            }
        });
    }
}