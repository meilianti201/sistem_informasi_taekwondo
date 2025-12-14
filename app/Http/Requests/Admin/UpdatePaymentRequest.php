<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'paid_amount' => ['required', 'integer', 'min:1'],
            'paid_at' => ['required', 'date'],
            'method' => ['nullable', 'string', 'max:100'],
            'reference' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'paid_amount.required' => 'Nominal pembayaran wajib diisi.',
            'paid_amount.integer' => 'Nominal pembayaran harus berupa angka.',
            'paid_amount.min' => 'Nominal pembayaran minimal :min.',
            'paid_at.required' => 'Tanggal pembayaran wajib diisi.',
            'paid_at.date' => 'Format tanggal pembayaran tidak valid.',
            'method.string' => 'Metode harus berupa teks.',
            'method.max' => 'Metode maksimal :max karakter.',
            'reference.string' => 'Referensi harus berupa teks.',
            'reference.max' => 'Referensi maksimal :max karakter.',
        ];
    }
}
