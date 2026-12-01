<?php

namespace App\Http\Requests\Peserta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Dipakai untuk tambah (store) dan ubah (update) peserta/admin.
 * Kalau di URL ada {participant}, berarti sedang mengubah data.
 */
class ParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        $id = $this->route('participant');
        if ($id) {
            $target = \App\Models\User::find($id);
            if ($target && $target->isSuperadmin() && !auth()->user()?->isSuperadmin()) {
                return false;
            }
        }

        return true;
    }

    public function rules(): array
    {
        $id = $this->route('participant');
        $allowedRoles = auth()->user()?->isSuperadmin() ? 'in:mahasiswa,admin' : 'in:mahasiswa';

        $rules = [
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($id)],
            'nim'   => ['nullable', 'digits:12', Rule::unique('users', 'nim')->ignore($id)],
            'prodi' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'digits_between:10,15'],
            'role'  => ['required', $allowedRoles],
        ];

        if (!$id) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'name'     => 'Nama',
            'email'    => 'Email',
            'nim'      => 'NIM',
            'prodi'    => 'Prodi',
            'no_hp'    => 'No HP',
            'password' => 'Password',
            'role'     => 'Role',
        ];
    }

    public function messages(): array
    {
        return [
            'required'       => ':attribute wajib diisi.',
            'email'          => 'Format email tidak valid.',
            'unique'         => ':attribute sudah dipakai peserta lain.',
            'digits'         => ':attribute harus berupa :digits digit angka.',
            'digits_between' => ':attribute harus berupa angka :min sampai :max digit.',
            'max.string'     => ':attribute maksimal :max karakter.',
            'min.string'     => ':attribute minimal :min karakter.',
            'confirmed'      => 'Konfirmasi password tidak sama.',
            'in'             => ':attribute tidak valid.',
        ];
    }
}
