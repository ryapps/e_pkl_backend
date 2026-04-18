<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddSiswaBimbinganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // role bisa dicek di middleware
    }

   public function rules(): array
{
    return [
        'id_mentor' => 'required|uuid|exists:mentor,id',
        'siswa'     => 'required|array|min:1',
        'siswa.*'   => 'required|uuid|exists:peserta,id',
    ];
}

    public function messages(): array
    {
        return [
            'id_mentor.required' => 'Mentor wajib dipilih.',
            'id_mentor.uuid'     => 'Format ID mentor tidak valid.',
            'id_mentor.exists'  => 'Mentor tidak ditemukan.',

            'siswa.required'   => 'Data siswa wajib diisi.',
            'siswa.array'      => 'Format data siswa tidak valid.',
            'siswa.min'        => 'Minimal harus memilih satu siswa.',
            'siswa.*.required' => 'ID siswa tidak boleh kosong.',
            'siswa.*.uuid'     => 'Format ID siswa tidak valid.',
            'siswa.*.exists'   => 'Siswa tidak ditemukan.',
        ];
    }
}