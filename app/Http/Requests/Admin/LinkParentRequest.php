<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LinkParentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'parent_id' => ['required', 'exists:parents,id'],
            'relation' => ['nullable', 'in:ayah,ibu,wali'],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_id.required' => 'Orang Tua wajib dipilih.',
            'parent_id.exists' => 'Orang Tua tidak ditemukan.',
            'relation.in' => 'Hubungan tidak valid.',
        ];
    }
}
