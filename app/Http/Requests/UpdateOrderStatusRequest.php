<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    'waiting_payment',
                    'confirmed',
                    'processing',
                    'ready',
                    'completed',
                    'cancelled',
                ]),
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status pesanan tujuan wajib diisi.',
            'status.in' => 'Status pesanan yang dipilih tidak valid.',
            'notes.max' => 'Catatan perubahan status maksimal 500 karakter.',
        ];
    }
}