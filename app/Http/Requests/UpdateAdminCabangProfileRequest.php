<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminCabangProfileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    /**
     * Prepare data before validation.
     * Accept legacy keys from clients that still send `foto` or `description`.
     */
    protected function prepareForValidation(): void
    {
        // Log ALL incoming input for debugging
        try {
            $all = $this->all();
            logger()->info('UpdateAdminCabangProfileRequest ALL input', ['all' => $all]);
        } catch (\Throwable $e) {
            // ignore logging errors
        }

        // map foto -> avatar (supports file upload or plain input)
        if ($this->has('foto') && !$this->has('avatar')) {
            $this->merge(['avatar' => $this->file('foto') ?? $this->input('foto')]);
        }

        // map description -> deskripsi
        if ($this->has('description') && !$this->has('deskripsi')) {
            $this->merge(['deskripsi' => $this->input('description')]);
        }

        // map nomor_hp -> telepon for backward-compatible internal fields
        if ($this->has('nomor_hp') && !$this->has('telepon')) {
            $this->merge(['telepon' => $this->input('nomor_hp')]);
        }
    }

    public function rules()
    {
        $userId = $this->user()->id;
        $hasPassword = !is_null($this->user()->password);

        // Base rules
        $rules = [
            'nama' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'nomor_hp' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'telepon')->ignore($userId)
            ],
            'avatar' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'deskripsi' => 'required|string',
        ];

        // Password rules differ depending on whether user already has a password
        if ($hasPassword) {
            $rules['old_password'] = 'nullable|required_with:new_password,confirm_password|string';
            $rules['new_password'] = [
                'nullable',
                'required_with:old_password,confirm_password',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[\d\W\s]/'
            ];
            $rules['confirm_password'] = 'nullable|required_with:old_password,new_password|string|same:new_password';
        } else {
            // First-time password set: allow new_password + confirm_password without requiring old_password
            $rules['old_password'] = 'nullable|string';
            $rules['new_password'] = [
                'nullable',
                'required_with:confirm_password',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[\d\W\s]/'
            ];
            $rules['confirm_password'] = 'nullable|required_with:new_password|string|same:new_password';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'nama.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'nomor_hp.required' => 'Nomor HP wajib diisi',
            'avatar.image' => 'File harus berupa gambar',
            'avatar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
            'avatar.max' => 'Ukuran gambar maksimal 2MB',
            'deskripsi.required' => 'Deskripsi wajib diisi',

            'old_password.required_with' => 'Password lama wajib diisi jika ingin mengubah password',
            'new_password.required_with' => 'Password baru wajib diisi jika ingin mengubah password',
            'new_password.min' => 'Password minimal 8 karakter',
            'new_password.regex' => 'Password harus mengandung huruf kecil dan minimal satu angka, simbol, atau spasi',
            'confirm_password.required_with' => 'Konfirmasi password wajib diisi jika ingin mengubah password',
            'confirm_password.same' => 'Konfirmasi password tidak cocok dengan password baru'
        ];
    }
}
