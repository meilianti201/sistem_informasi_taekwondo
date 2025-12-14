<?php

namespace App\Http\Requests\ParentRole;

use Illuminate\Foundation\Http\FormRequest;

class FilterAnnouncementRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->role === 'orang_tua';
    }

    public function rules()
    {
        return [
            'athlete_id' => ['nullable', 'integer', 'exists:athletes,id'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ];
    }

    public function messages()
    {
        return [
            'athlete_id.integer' => 'Pilihan anak tidak valid.',
            'athlete_id.exists' => 'Anak yang dipilih tidak ditemukan.',
            'from_date.date' => 'Format tanggal dari tidak valid.',
            'to_date.date' => 'Format tanggal sampai tidak valid.',
            'to_date.after_or_equal' => 'Tanggal sampai harus sama atau setelah tanggal dari.',
        ];
    }
}
