<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class UpdateProfileAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6',
            'password_confirmation' => 'required|string|min:6',
            'avatar'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            // Nama
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 255 karakter.',

            // Email
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',

            // Telepon
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.string' => 'Nomor telepon harus berupa teks.',
            'telepon.max' => 'Nomor telepon maksimal 20 karakter.',

            // Password
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.string' => 'Password lama harus berupa teks.',

            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.string' => 'Password baru harus berupa teks.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',

            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.string' => 'Konfirmasi password harus berupa teks.',
            'password_confirmation.min' => 'Konfirmasi password minimal 6 karakter.',

            //avatar
            'avatar.required' => 'Foto wajib diunggah.',
            'avatar.image' => 'File yang diunggah harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'avatar.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }

    /**
     * Validasi tambahan:
     * - password lama harus benar
     * - password baru harus sama dengan konfirmasi
     * - password baru tidak boleh sama dengan yang lama
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $user = auth()->user();

            // Pastikan user ada
            if (!$user) {
                $validator->errors()->add('user', 'User tidak ditemukan.');
                return;
            }

            // Password lama harus cocok
            if (!Hash::check($this->password_lama, $user->password)) {
                $validator->errors()->add('password_lama', 'Password lama salah.');
            }

            // Password baru harus sama dengan konfirmasi
            if ($this->password_baru !== $this->password_confirmation) {
                $validator->errors()->add('password_confirmation', 'Konfirmasi password tidak sesuai.');
            }

            // Password baru tidak boleh sama dengan lama
            if (Hash::check($this->password_baru, $user->password)) {
                $validator->errors()->add('password_baru', 'Password baru tidak boleh sama dengan password lama.');
            }
        });
    }
}
