<?php

namespace App\Http\Requests\Coach;

use Illuminate\Foundation\Http\FormRequest;

class SaveAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'pelatih';
    }

    public function rules(): array
    {
        return [
            'records' => ['required', 'array'],
            'records.*.athlete_id' => ['required', 'integer', 'exists:athletes,id'],
            'records.*.status' => ['required', 'in:hadir,izin,sakit,absen'],
            'records.*.remarks' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'records.required' => 'Data kehadiran wajib diisi.',
            'records.array' => 'Format data kehadiran tidak valid.',
            'records.*.athlete_id.required' => 'Atlet wajib dipilih.',
            'records.*.athlete_id.integer' => 'Data atlet tidak valid.',
            'records.*.athlete_id.exists' => 'Atlet tidak ditemukan.',
            'records.*.status.required' => 'Status kehadiran wajib dipilih.',
            'records.*.status.in' => 'Status kehadiran tidak valid.',
            'records.*.remarks.string' => 'Keterangan harus berupa teks.',
            'records.*.remarks.max' => 'Keterangan maksimal :max karakter.',
        ];
    }
}
