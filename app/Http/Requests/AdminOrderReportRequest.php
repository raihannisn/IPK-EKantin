<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminOrderReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'order_status' => [
                'nullable',
                Rule::in(['waiting_payment', 'confirmed', 'processing', 'ready', 'completed', 'cancelled']),
            ],
            'payment_status' => ['nullable', Rule::in(['pending', 'paid', 'failed', 'expired', 'refunded'])],
            'payment_method' => ['nullable', Rule::in(['qris', 'cash'])],
        ];
    }
}
