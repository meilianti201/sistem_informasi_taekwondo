<?php

namespace App\Http\Requests\Athlete;

use Illuminate\Foundation\Http\FormRequest;

class FilterAnnouncementRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->role === 'atlet';
    }

    public function rules()
    {
        return [
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ];
    }

    public function messages()
    {
        return [
            'from_date.date' => 'Format tanggal dari tidak valid.',
            'to_date.date' => 'Format tanggal sampai tidak valid.',
            'to_date.after_or_equal' => 'Tanggal sampai harus sama atau setelah tanggal dari.',
        ];
    }
}
