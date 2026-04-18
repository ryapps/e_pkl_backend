<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusPresentasiRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
     public function rules(): array
    {
        return [
            'id_jadwal_presentasi' => 'required|exists:jadwal_presentasi,id',
            'id_peserta' => 'required|exists:peserta,id',
            'status' => 'required|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'id_jadwal_presentasi.required' => 'Jadwal presentasi wajib diisi',
            'id_jadwal_presentasi.exists' => 'Jadwal tidak ditemukan',

            'id_peserta.required' => 'Peserta wajib diisi',
            'id_peserta.exists' => 'Peserta tidak ditemukan',

            'status.required' => 'Status wajib diisi',
            'status.boolean' => 'Status harus 0 atau 1',
        ];
    }
}
