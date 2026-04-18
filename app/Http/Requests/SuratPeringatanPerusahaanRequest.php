<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratPeringatanPerusahaanRequest extends FormRequest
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
            'id_peserta'    => 'nullable|uuid|exists:peserta,id',
            'id_cabang'     => 'nullable|uuid|exists:cabang,id',
            'id_perusahaan' => 'nullable|uuid|exists:perusahaan,id',
            'nomor_surat'   => 'nullable|string|max:100',
            'keterangan_sp' => 'nullable|string',
            'isi_sp'        => 'nullable|string',
            'status_sp'     => 'nullable|in:SP1,SP2,SP3',
        ];
    }

    public function messages()
    {
        return [
            'id_peserta.uuid'    => 'Id peserta harus berupa UUID!',
            'id_peserta.exists'  => 'Peserta tidak ditemukan!',
            'id_cabang.uuid'     => 'Id cabang harus berupa UUID!',
            'id_cabang.exists'   => 'Cabang tidak ditemukan!',
            'id_perusahaan.uuid' => 'Id perusahaan harus berupa UUID!',
            'id_perusahaan.exists' => 'Perusahaan tidak ditemukan!',
            'nomor_surat.max'    => 'Nomor surat maksimal 100 karakter.',
            'isi_sp.string'      => 'Isi SP harus berupa teks.',
            'keterangan_sp.string' => 'Keterangan SP harus berupa teks.',
            'status_sp.in'       => 'Status SP hanya boleh SP1, SP2, atau SP3.',
        ];
    }

    protected function prepareForValidation()
    {
        if (auth()->check() && auth()->user()->perusahaan) {
            $this->merge(['id_perusahaan' => auth()->user()->perusahaan->id]);
        }
    }
}
