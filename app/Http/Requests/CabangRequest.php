<?php

namespace App\Http\Requests;


class CabangRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // jika method nya PUT/PATCH maka buat beberapa field menjadi sometimes (opsional/tidak wajib diisi)
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return [
                'nama' => 'sometimes|string',
                'bidang_usaha' => 'sometimes|string',
                'provinsi' => 'sometimes|string',
                'kota' => 'sometimes|string',
                'alamat' => 'sometimes|string',
                'logo' => 'sometimes|image|mimes:png,jpeg,jpg|max:2048',
                'profil_cover' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                'email' => 'sometimes|email',
            ];
        }

        return [
            'nama' => 'required|string',
            'telepon' => 'sometimes|string',
            'bidang_usaha' => 'required|string',
            'provinsi' => 'required|string',
            'kota' => 'required|string',
            'alamat' => 'required|string',
            'logo' => 'required|image|mimes:png,jpeg,jpg|max:2048',
            'profil_cover' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }
}
