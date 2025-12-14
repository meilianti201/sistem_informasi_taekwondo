<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AssignCoachRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'coach_id' => ['nullable', 'exists:coaches,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'coach_id.exists' => 'Pelatih tidak ditemukan.',
        ];
    }
}
