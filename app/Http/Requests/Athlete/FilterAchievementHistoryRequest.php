<?php

namespace App\Http\Requests\Athlete;

use Illuminate\Foundation\Http\FormRequest;

class FilterAchievementHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'atlet';
    }

    public function rules(): array
    {
        return [
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'medal' => ['nullable', 'string', 'in:emas,perak,perunggu,partisipasi'],
        ];
    }

    public function messages(): array
    {
        return [
            'from_date.date' => 'Tanggal awal harus berupa tanggal yang valid.',
            'to_date.date' => 'Tanggal akhir harus berupa tanggal yang valid.',
            'to_date.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
            'medal.in' => 'Pilihan medali tidak valid.',
        ];
    }
}
