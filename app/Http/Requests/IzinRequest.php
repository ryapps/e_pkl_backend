<?php

namespace App\Http\Requests;


class IzinRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->isUpdate()) {
            return [
                'mulai' => 'sometimes|date',
                "selesai" => 'sometimes|date|after_or_equal:mulai',
                'deskripsi' => 'sometimes|string',
                'jenis' => 'sometimes|string|in:izin,sakit',
                'bukti' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                'status_izin' => 'sometimes|string',
            ];
        }
        return [
            'mulai' => 'required|date',
            "selesai" => 'required|date|after_or_equal:mulai',
            'deskripsi' => 'required|string',
            'jenis' => 'required|string|in:izin,sakit',
            'bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'mulai.required' => 'Tanggal mulai izin wajib diisi.',
            'mulai.date' => 'Tanggal mulai harus berupa format tanggal yang valid.',

            'selesai.required' => 'Tanggal selesai izin wajib diisi.',
            'selesai.date' => 'Tanggal selesai harus berupa format tanggal yang valid.',
            'selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',

            'deskripsi.required' => 'Deskripsi izin wajib diisi.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',

            'jenis.required' => 'Jenis izin wajib diisi.',
            'jenis.string' => 'Jenis izin harus berupa teks.',
            'jenis.in' => 'Jenis izin hanya boleh berupa izin atau sakit.',

            'bukti.required' => 'Bukti izin (gambar) wajib diunggah.',
            'bukti.image' => 'Bukti izin harus berupa file gambar.',
            'bukti.mimes' => 'Bukti izin harus berformat jpeg, png, atau jpg.',
            'bukti.max' => 'Ukuran bukti izin maksimal 2 MB.',

            'status_izin.string' => 'Status izin harus berupa teks.',
            'status_izin.in' => 'Status izin hanya boleh menunggu, diterima, atau ditolak.',
        ];
    }
}
