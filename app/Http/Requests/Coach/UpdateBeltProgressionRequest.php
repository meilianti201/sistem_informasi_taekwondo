<?php

namespace App\Http\Requests\Coach;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBeltProgressionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'pelatih';
    }

    public function rules(): array
    {
        return [
            'to_belt_id' => ['required', 'integer', 'exists:belts,id'],
            'exam_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'to_belt_id.required' => 'Sabuk tujuan wajib dipilih.',
            'to_belt_id.integer' => 'Data sabuk tujuan tidak valid.',
            'to_belt_id.exists' => 'Sabuk tujuan tidak ditemukan.',
            'exam_date.date' => 'Tanggal ujian tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal :max karakter.',
        ];
    }
}
