<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApproveManyIzinRequest extends FormRequest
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
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:izin,id', // pastikan tiap id izin valid
            'status_izin' => 'required|string|in:diterima,ditolak',
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'Daftar ID wajib diisi.',
            'ids.array' => 'Format ID harus berupa array.',
            'ids.*.integer' => 'ID izin harus berupa angka.',
            'ids.*.exists' => 'Salah satu ID izin tidak ditemukan.',
            'status_izin.required' => 'Status izin wajib diisi.',
            'status_izin.in' => 'Status hanya boleh diterima atau ditolak.',
        ];
    }
}
