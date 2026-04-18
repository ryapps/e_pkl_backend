<?php

namespace App\Http\Requests;

use App\Models\Perusahaan;

class ProfileSuperAdminRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'password_lama' => 'nullable|string|min:8',
            'password_baru' => 'nullable|string|min:8',
            'avatar' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tidak boleh kosong.',
            'nama.string'   => 'Nama harus berupa teks.',
            'nama.max'      => 'Nama tidak boleh lebih dari 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email ini sudah digunakan oleh pengguna lain.',

            'avatar.image' => 'Avatar harus berupa file gambar.',
            'avatar.mimes' => 'Avatar hanya boleh bertipe png, jpg, atau jpeg.',
            'avatar.max'   => 'Ukuran avatar maksimal 2MB.',
        ];
    }
}
