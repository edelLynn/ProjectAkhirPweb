<?php

namespace App\Http\Requests\Pendaftaran;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminStoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'mahasiswa'),
            ],
            'event_id' => ['required', 'integer', 'exists:events,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Silakan pilih peserta mahasiswa.',
            'user_id.integer' => 'Peserta yang dipilih tidak valid.',
            'user_id.exists' => 'Peserta harus berstatus mahasiswa yang terdaftar.',
            'event_id.required' => 'Silakan pilih kegiatan.',
            'event_id.integer' => 'Pilihan kegiatan tidak valid.',
            'event_id.exists' => 'Kegiatan yang dipilih tidak ditemukan.',
        ];
    }
}
