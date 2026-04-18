<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SesiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('post')) {
            return [
                'nama'          => 'required|string|max:255',
                'foto'          => 'nullable|string|max:255',
                'kuota_peserta' => 'nullable|integer|min:1'
            ];
        }

        return [
            'nama'          => 'sometimes|string|max:255',
            'foto'          => 'nullable|string|max:255',
            'kuota_peserta' => 'nullable|integer|min:1'
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama sesi wajib diisi',
            'nama.string'   => 'Nama sesi harus berupa teks',
            'nama.max'      => 'Nama sesi maksimal 255 karakter',

            'foto.string' => 'Foto harus berupa string/path file',
            'foto.max'    => 'Nama foto maksimal 255 karakter',

            'kuota_peserta.integer' => 'Kuota peserta harus berupa angka',
            'kuota_peserta.min'     => 'Kuota peserta minimal 1',
        ];
    }
}