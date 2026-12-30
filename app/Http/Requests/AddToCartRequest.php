<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'quantity.min' => 'Jumlah minimal pembelian adalah 1.',
            'quantity.max' => 'Jumlah maksimal per item adalah 99.',
        ];
    }
}