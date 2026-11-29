<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AnggotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('kelola-perpustakaan') ?? false;
    }

    public function rules(): array
    {
        // null saat tambah, model Anggota saat ubah
        $anggota = $this->route('anggota');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($anggota?->user_id),
            ],
            'password' => [
                $anggota ? 'nullable' : 'required',
                'confirmed',
                Password::defaults(),
            ],
            'nomor_anggota' => [
                'required', 'string', 'max:50',
                Rule::unique('anggota', 'nomor_anggota')->ignore($anggota?->id),
            ],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/^(\+62|0)[0-9]{8,14}$/'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'password',
            'nomor_anggota' => 'nomor anggota',
            'alamat' => 'alamat',
            'no_telepon' => 'nomor telepon',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nomor_anggota.unique' => 'Nomor anggota sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'no_telepon.regex' => 'Nomor telepon harus diawali 0 atau +62 dan hanya berisi angka.',
        ];
    }
}