<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TotalJurnalPeriodeRequest extends FormRequest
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
            'id_peserta' => 'required|string|exists:peserta,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'id_peserta.required' => 'Peserta harus dipilih.',
            'id_peserta.exists'   => 'Peserta tidak ditemukan.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date'     => 'Format tanggal mulai tidak valid.',
            'end_date.required'   => 'Tanggal akhir wajib diisi.',
            'end_date.date'       => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.',
        ];
    }
}
