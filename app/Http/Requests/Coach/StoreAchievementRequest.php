<?php

namespace App\Http\Requests\Coach;

use Illuminate\Foundation\Http\FormRequest;

class StoreAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'pelatih';
    }

    public function rules(): array
    {
        return [
            'athlete_id' => ['required', 'integer', 'exists:athletes,id'],
            'event_name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'medal' => ['nullable', 'in:emas,perak,perunggu,partisipasi'],
            'category' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'athlete_id.required' => 'Atlet wajib dipilih.',
            'athlete_id.integer' => 'Data atlet tidak valid.',
            'athlete_id.exists' => 'Atlet tidak ditemukan.',

            'event_name.required' => 'Nama kejuaraan wajib diisi.',
            'event_name.string' => 'Nama kejuaraan harus berupa teks.',
            'event_name.max' => 'Nama kejuaraan maksimal :max karakter.',

            'event_date.required' => 'Tanggal kejuaraan wajib diisi.',
            'event_date.date' => 'Tanggal kejuaraan tidak valid.',

            'medal.in' => 'Medali harus salah satu dari: emas, perak, perunggu, atau partisipasi.',

            'category.string' => 'Kategori harus berupa teks.',
            'category.max' => 'Kategori maksimal :max karakter.',

            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal :max karakter.',
        ];
    }
}
