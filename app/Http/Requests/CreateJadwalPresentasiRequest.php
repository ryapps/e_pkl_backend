<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateJadwalPresentasiRequest extends BaseFormRequest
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
        if ($this->isUpdate()) {
            return [
                'projek' => 'sometimes|string|min:10',
                'kuota' => 'sometimes|integer|min:1',
                'lokasi' => 'nullable|string',
                'link_zoom' => 'nullable|url',
                'tanggal' => 'sometimes|date|after:yesterday',
                'waktu_mulai' => 'sometimes|date_format:H:i',
                'waktu_selesai' => 'sometimes|date_format:H:i|after:waktu_mulai',
                'tipe' => 'sometimes|in:offline,online',
            ];
        }
        return [
            'kuota' => 'required|integer|min:1',
            'lokasi' => 'nullable|string',
            'link_zoom' => 'nullable|url',
            'tanggal' => 'required|date|after:yesterday',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'tipe' => 'required|in:offline,online',
        ];
    }

    public function messages(): array
    {
        return [
            'projek.required' => 'Porjek harus diisi',
            'projek.string' => 'Berupa teks',
            'projek.min' => 'Minimal 10',

            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.integer' => 'Kuota harus berupa angka.',
            'kuota.min' => 'Kuota minimal 1.',

            'lokasi.string' => 'Lokasi harus berupa teks.',

            'link_zoom.url' => 'Link Zoom harus berupa URL yang valid.',

            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Tanggal harus berupa format tanggal yang benar.',
            'tanggal.after' => 'Tanggal harus setelah hari ini.',

            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.date_format' => 'Waktu mulai harus dalam format HH:ii.',

            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.date_format' => 'Waktu selesai harus dalam format HH:ii.',
            'waktu_selesai.after' => 'Waktu selesai harus setelah waktu mulai.',

            'tipe.required' => 'Tipe presentasi wajib diisi.',
            'tipe.in' => 'Tipe hanya boleh bernilai offline atau online.',
        ];
    }
}

