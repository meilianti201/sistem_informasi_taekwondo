<?php

namespace App\Http\Requests\ParentRole;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterAchievementHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'orang_tua';
    }

    public function rules(): array
    {
        $athleteIds = $this->user()?->parentProfile?->athletes?->pluck('id')->all() ?? [];

        return [
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'medal' => ['nullable', 'string', 'in:emas,perak,perunggu,partisipasi'],
            'athlete_id' => ['nullable', 'integer', Rule::in($athleteIds)],
        ];
    }

    public function messages(): array
    {
        return [
            'from_date.date' => 'Tanggal awal harus berupa tanggal yang valid.',
            'to_date.date' => 'Tanggal akhir harus berupa tanggal yang valid.',
            'to_date.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
            'medal.in' => 'Pilihan medali tidak valid.',
            'athlete_id.in' => 'Anak yang dipilih tidak valid.',
        ];
    }
}
