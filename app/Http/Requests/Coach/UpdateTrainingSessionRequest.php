<?php

namespace App\Http\Requests\Coach;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrainingSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'pelatih';
    }

    public function rules(): array
    {
        return [
            'location_id' => ['required', 'exists:training_locations,id'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after:start_at'],
            'title' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'location_id.required' => 'Lokasi latihan wajib dipilih.',
            'location_id.exists' => 'Lokasi latihan tidak valid.',
            'start_at.required' => 'Waktu mulai wajib diisi.',
            'start_at.date' => 'Waktu mulai harus berupa tanggal yang valid.',
            'end_at.date' => 'Waktu selesai harus berupa tanggal yang valid.',
            'end_at.after' => 'Waktu selesai harus setelah waktu mulai.',
            'title.string' => 'Judul harus berupa teks.',
            'title.max' => 'Judul maksimal :max karakter.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal :max karakter.',
        ];
    }
}
