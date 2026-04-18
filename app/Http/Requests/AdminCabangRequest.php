<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class AdminCabangRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($user = $this->user()) {
            $this->merge([
                'id_user' => $user->id,
                'id_cabang' => $user->id_cabang_aktif,
            ]);
        }
    }


    public function rules(): array
{
    // cek apakah ini update
    $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

    return [
        'id_user'    => 'nullable|exists:users,id',
        'id_cabang'  => 'nullable|exists:cabang,id',

        'nama'        => $isUpdate ? 'sometimes|string|max:100' : 'required|string|max:100',
        'email'       => $isUpdate 
                            ? 'sometimes|email|max:150|unique:admin_cabang,email,' . $this->id
                            : 'required|email|max:150|unique:admin_cabang,email',
        'nomor_hp'    => $isUpdate ? 'sometimes|string|max:20' : 'required|string|max:20',

        'password'    => $this->isMethod('post')
                    ? 'required|min:8'
                    : 'nullable|min:8',

        'avatar'       => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
        'description' => 'sometimes|string|max:500',
    ];
}


    public function messages(): array
    {
        return [
            'nama.required'     => 'Nama wajib diisi',
            'email.required'    => 'Email wajib diisi',
            'email.email'       => 'Format email tidak valid',
            'email.unique'      => 'Email sudah digunakan',
            'nomor_hp.required'    => 'Nomor HP wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min'      => 'Password minimal 8 karakter',
            'avatar.image'       => 'File harus berupa gambar',
            'avatar.mimes'       => 'Format foto harus jpg, jpeg, atau png',
        ];
    }
}