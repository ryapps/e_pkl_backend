<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkJamKantorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
    return [

        'jam_kantor' => ['required','array'],

        'jam_kantor.*.hari' => ['required', 'string', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],

        'jam_kantor.*.status' => ['nullable','boolean'],

        'jam_kantor.*.sesi' => ['nullable','array'],

        'jam_kantor.*.sesi.*.id_sesi' => ['required', 'uuid', 'exists:sesi,id'],

        'jam_kantor.*.sesi.*.masuk' => ['required', 'date_format:H:i'],

        'jam_kantor.*.sesi.*.pulang' => ['required','date_format:H:i'
        ],
      ];
    }
}