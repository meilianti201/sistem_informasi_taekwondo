<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PaymentReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'year' => ['nullable', 'integer', 'min:2000', 'max:' . ((int) date('Y') + 1)],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
        ];
    }

    public function messages(): array
    {
        return [
            'year.integer' => 'Tahun harus berupa angka.',
            'year.min' => 'Tahun minimal :min.',
            'year.max' => 'Tahun maksimal :max.',
            'month.integer' => 'Bulan harus berupa angka.',
            'month.min' => 'Bulan minimal :min.',
            'month.max' => 'Bulan maksimal :max.',
        ];
    }
}
