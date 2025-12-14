<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBeltRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('belt')?->id;
        return [
            'name' => ['required', 'string', 'max:100', 'unique:belts,name,' . $id],
            'level_order' => ['required', 'integer', 'min:1', 'max:255', 'unique:belts,level_order,' . $id],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tingkatan wajib diisi.',
            'name.string' => 'Nama tingkatan harus berupa teks.',
            'name.max' => 'Nama tingkatan maksimal :max karakter.',
            'name.unique' => 'Nama tingkatan sudah digunakan.',
            'level_order.required' => 'Urutan tingkat wajib diisi.',
            'level_order.integer' => 'Urutan tingkat harus berupa angka.',
            'level_order.min' => 'Urutan tingkat minimal :min.',
            'level_order.max' => 'Urutan tingkat maksimal :max.',
            'level_order.unique' => 'Urutan tingkat sudah digunakan.',
        ];
    }
}
