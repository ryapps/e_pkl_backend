<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PresentasiRequest extends FormRequest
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
    return [
        "id_jadwal_presentasi" => "required|string|exists:jadwal_presentasi,id",
        // "catatan" => "nullable|string|min:5",
    ];
}

public function messages(): array
{
    return [
        'id_jadwal_presentasi.required' => 'ID jadwal presentasi wajib diisi.',
        'id_jadwal_presentasi.string' => 'ID jadwal presentasi harus berupa teks.',
        'id_jadwal_presentasi.exists' => 'ID jadwal presentasi tidak ditemukan.',

        // 'catatan.string' => 'Catatan harus berupa teks.',
        // 'catatan.min' => 'Catatan minimal 5 karakter.',
    ];
}

}