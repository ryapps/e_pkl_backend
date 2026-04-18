<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PiketPesertaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "peserta" => "required|array|min:1",
            "peserta.*" => "required|uuid|exists:peserta,id",
        ];
    }
    public function messages(): array
    {
        return [
            'peserta.required' => 'Daftar peserta wajib diisi.',
            'peserta.array' => 'Peserta harus berupa array.',
            'peserta.min' => 'Setidaknya harus ada 1 peserta.',

            'peserta.*.required' => 'ID peserta wajib diisi.',
            'peserta.*.uuid' => 'ID peserta harus berupa UUID yang valid.',
            'peserta.*.exists' => 'Peserta tidak ditemukan di database.',
        ];
    }
}
