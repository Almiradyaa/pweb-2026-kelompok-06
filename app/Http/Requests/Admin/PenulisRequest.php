<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PenulisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('kelola-perpustakaan') ?? false;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'biografi' => ['nullable', 'string', 'max:5000'],
            'negara' => ['required', 'string', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama penulis',
            'biografi' => 'biografi',
            'negara' => 'negara',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
        ];
    }
}