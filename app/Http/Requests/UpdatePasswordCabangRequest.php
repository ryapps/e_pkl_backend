<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordCabangRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'old_password' => 'required|string',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',           // Minimal 1 huruf kecil
                'regex:/[\d\W\s]/'         // Minimal 1 angka, simbol, atau spasi
            ],
            'confirm_password' => 'required|string|same:new_password'
        ];
    }

    public function messages()
    {
        return [
            'old_password.required' => 'Password lama wajib diisi',
            'new_password.required' => 'Password baru wajib diisi',
            'new_password.min' => 'Password minimal 8 karakter',
            'new_password.regex' => 'Password harus mengandung huruf kecil dan minimal satu angka, simbol, atau spasi',
            'confirm_password.required' => 'Konfirmasi password wajib diisi',
            'confirm_password.same' => 'Konfirmasi password tidak cocok dengan password baru'
        ];
    }
}
