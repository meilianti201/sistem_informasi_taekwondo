<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use App\Models\MembershipFee;
use Illuminate\Support\Carbon;

class UpdateMembershipFeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'integer', 'min:0'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after:effective_from'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'Nominal iuran wajib diisi.',
            'amount.integer' => 'Nominal iuran harus berupa angka.',
            'amount.min' => 'Nominal iuran minimal :min.',
            'effective_from.required' => 'Tanggal mulai berlaku wajib diisi.',
            'effective_from.date' => 'Tanggal mulai berlaku tidak valid.',
            'effective_to.date' => 'Tanggal akhir berlaku tidak valid.',
            'effective_to.after' => 'Tanggal akhir berlaku harus setelah tanggal mulai berlaku.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal :max karakter.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) return;

            $from = Carbon::parse($this->input('effective_from'))->toDateString();
            $to = $this->filled('effective_to') ? Carbon::parse($this->input('effective_to'))->toDateString() : null;
            $currentId = $this->route('fee')?->id;

            $exists = MembershipFee::query()
                ->when($currentId, fn($q) => $q->where('id', '!=', $currentId))
                ->where('effective_from', '<=', $to ?? '9999-12-31')
                ->where(function ($q) use ($from) {
                    $q->whereNull('effective_to')->orWhere('effective_to', '>=', $from);
                })
                ->exists();

            if ($exists) {
                $v->errors()->add('effective_from', 'Periode iuran bertumpuk dengan periode yang sudah ada.');
            }
        });
    }
}
