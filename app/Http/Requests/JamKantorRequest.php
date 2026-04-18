<?php

namespace App\Http\Requests;

class JamKantorRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isUpdate()) {
            return [
                'masuk' => 'sometimes|date_format:H:i|before:istirahat',
                'istirahat' => 'sometimes|date_format:H:i|after:masuk|before:kembali',
                'kembali' => 'sometimes|date_format:H:i|after:istirahat|before:pulang',
                'pulang' => 'sometimes|date_format:H:i|after:kembali',
                'status' => 'required|in:masuk,libur',
            ];
        }

        return [
            'hari' => 'required|string|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'masuk' => 'required|date_format:H:i|before:istirahat',
            'istirahat' => 'nullable|date_format:H:i|after:masuk|before:kembali',
            'kembali' => 'nullable|date_format:H:i|after:istirahat|before:pulang',
            'pulang' => 'required|date_format:H:i|after:kembali',
            'status' => 'required|in:masuk,libur',
        ];
    }

    public function messages(): array
    {
        return [
            'hari.in' => 'Hari harus salah satu dari senin, selasa, rabu, kamis, jumat, sabtu, atau minggu.',
            'hari.required' => 'Hari wajib diisi.',
            'masuk.required' => 'Waktu masuk wajib diisi.',
            'masuk.date_format' => 'Format jam masuk tidak valid. Gunakan format HH:MM.',
            'istirahat.date_format' => 'Format jam istirahat tidak valid. Gunakan format HH:MM.',
            'istirahat.after' => 'Jam istirahat harus setelah jam masuk.',
            'kembali.date_format' => 'Format jam kembali tidak valid. Gunakan format HH:MM.',
            'kembali.after' => 'Jam kembali harus setelah jam istirahat.',
            'pulang.required' => 'Waktu pulang wajib diisi.',
            'pulang.date_format' => 'Format jam pulang tidak valid. Gunakan format HH:MM.',
            'pulang.after' => 'Jam pulang harus setelah jam kembali.',
            'status.required' => 'Pilih status masuk atau libur.',
        ];
    }
}