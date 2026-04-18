<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RfidRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // untuk metode PUT (update)
        if ($this->method() == 'PUT') {
            return
                [
                    'rfid_code' => [
                        'sometimes',
                        'string',
                        'max:10',
                        Rule::unique('rfid', 'rfid_code')->ignore($this->rfid),
                    ],
                ];
        }
        // untuk metode POST (create)
        return
            [
                'id_peserta' => ['required', 'uuid', 'exists:peserta,id'],
            ];
    }

    public function messages(): array
    {
        // message untuk validasi
        return [
            'id_peserta.required' => 'ID peserta wajib diisi.',
            'id_peserta.uuid' => 'ID peserta harus berupa UUID yang valid.',
            'id_peserta.exists' => 'ID peserta tidak ditemukan di database.',

            'rfid_code.required' => 'Kode RFID wajib diisi.',
            'rfid_code.max' => 'Kode RFID maksimal terdiri dari 10 karakter.',
            'rfid_code.unique' => 'Kode RFID sudah digunakan.',
        ];
    }
}
