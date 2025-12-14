<?php

namespace App\Http\Requests\Coach;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeltProgressionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'pelatih';
    }

    public function rules(): array
    {
        return [
            'athlete_id' => ['required', 'integer', 'exists:athletes,id'],
            'to_belt_id' => ['required', 'integer', 'exists:belts,id'],
            'exam_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'athlete_id.required' => 'Atlet wajib dipilih.',
            'athlete_id.integer' => 'Data atlet tidak valid.',
            'athlete_id.exists' => 'Atlet tidak ditemukan.',
            'to_belt_id.required' => 'Sabuk tujuan wajib dipilih.',
            'to_belt_id.integer' => 'Data sabuk tujuan tidak valid.',
            'to_belt_id.exists' => 'Sabuk tujuan tidak ditemukan.',
            'exam_date.date' => 'Tanggal ujian tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal :max karakter.',
        ];
    }
}
