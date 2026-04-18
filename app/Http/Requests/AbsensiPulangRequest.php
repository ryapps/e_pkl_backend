<?php

namespace App\Http\Requests;

class AbsensiPulangRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // id_peserta diambil dari auth()->user()->peserta->id, tidak perlu input dari user
            // Accept both HH:MM and HH:MM:SS formats
            'jam_pulang_real' => 'required|regex:/^\d{1,2}:\d{2}(:\d{2})?$/',
            'tanggal' => 'nullable|date_format:Y-m-d',
        ];
    }

    public function messages(): array
    {
        return [
            'jam_pulang_real.required' => 'Jam pulang wajib diisi.',
            'jam_pulang_real.date_format' => 'Format jam pulang tidak valid. Gunakan format HH:MM.',
            'tanggal.date_format' => 'Format tanggal tidak valid. Gunakan format YYYY-MM-DD.',
        ];
    }
}
