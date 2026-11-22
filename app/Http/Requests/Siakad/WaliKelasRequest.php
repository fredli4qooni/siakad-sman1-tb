<?php

namespace App\Http\Requests\Siakad;

use Illuminate\Foundation\Http\FormRequest;

class WaliKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasAdminAccess();
    }

    public function rules(): array
    {
        return [
            'kelas_id' => [$this->route('kelas') ? 'nullable' : 'required', 'exists:kelas,id'],
            'wali_kelas_id' => ['required', 'exists:guru,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelas_id.required' => 'Rombel kelas wajib dipilih.',
            'kelas_id.exists' => 'Rombel kelas yang dipilih tidak valid.',
            'wali_kelas_id.required' => 'Guru wali kelas wajib dipilih.',
            'wali_kelas_id.exists' => 'Guru yang dipilih tidak valid.',
        ];
    }
}
