<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratPenerimaanCabangRequest extends BaseFormRequest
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
                // "id_peserta" => "sometimes|string|exists:peserta,id",
                "nama" => "sometimes|string",
                "sekolah" => "sometimes|string",
                "keterangan_sp" => "sometimes|string",
                "status_sp" => "sometimes|in:SP1,SP2,SP3",
                "tanggal" => 'sometimes|date',
            ];
        }
        return [
            "id_peserta" => "required|uuid|exists:peserta,id",
            "keterangan_sp" => "required|string",
            "status_sp" => "required|in:SP1,SP2,SP3",
            "tanggal" => 'required|date',
        ];
    }
}
