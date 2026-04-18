<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PiketRequest extends BaseFormRequest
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
            // id_cabang is optional - only for cabang role
            // perusahaan role cannot specify id_cabang
            "id_cabang" => "sometimes|nullable|uuid|exists:cabang,id", 
            // "id_perusahaan" => "required|nullable|uuid|exists:perusahaan,id",

            "shift" => $this->isUpdate()
                ? "sometimes|in:pagi,sore"
                : "required|in:pagi,sore",

            "hari" => $this->isUpdate()
                ? "sometimes|in:senin,selasa,rabu,kamis,jumat"
                : "required|in:senin,selasa,rabu,kamis,jumat",

            "peserta" => $this->isUpdate()
                ? "sometimes|array|min:1"
                : "required|array|min:1",

            "peserta.*" => "uuid|distinct",
        ];
    }
    public function messages(): array
    {
        return [
            'id_cabang.required' => 'ID cabang wajib diisi.',
            'id_cabang.uuid' => 'ID cabang harus berupa UUID yang valid.',
            'id_cabang.exists' => 'ID cabang tidak ditemukan di database.',

            // 'id_perusahaan.required' => 'ID perusahaan wajib diisi.',
            // 'id_perusahaan.uuid' => 'ID perusahaan harus berupa UUID yang valid.',
            // 'id_perusahaan.exists' => 'ID perusahaan tidak ditemukan di database.',

            'shift.required' => 'Shift wajib diisi.',
            'shift.in' => 'Shift harus salah satu dari: pagi atau sore.',

            'hari.required' => 'Hari wajib diisi.',
            'hari.in' => 'Hari harus salah satu dari: senin, selasa, rabu, kamis, atau jumat.',

            'peserta.required' => 'Daftar peserta wajib diisi.',
            'peserta.array' => 'Peserta harus berupa array.',
            'peserta.min' => 'Setidaknya harus ada 1 peserta.',

            'peserta.*.uuid' => 'ID peserta harus berupa UUID yang valid.',
            'peserta.*.distinct' => 'Setiap peserta harus unik.',
        ];
    }
}
