<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SuratAdminRequest extends FormRequest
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
        return match ($this->method()) {
            'POST'  => $this->createRules(),
            'PUT', 'PATCH' => $this->updateRules(),
            default => [],
        };
    }

    public function createRules(): array
    {
        return [
            // ===== FIELD UMUM (tabel surat) =====
            'jenis' => ['required', Rule::in(['penerimaan', 'peringatan'])],

            'id_peserta' => 'nullable|uuid|exists:peserta,id',
            'id_cabang'  => 'nullable|uuid|exists:cabang,id',
            'no_surat'   => 'nullable|string',
            'keterangan_surat' => 'nullable|string',
            'alasan'     => 'nullable|string',
            'file_path'  => 'nullable|string',

            // ===== PENERIMAAN =====
            'id_perusahaan' => 'nullable:jenis,penerimaan|uuid|exists:perusahaan,id',
            'nama'          => 'required_if:jenis,penerimaan|string',
            'jurusan'       => 'required_if:jenis,penerimaan|string',
            'nomer_surat'   => 'nullable|string',
            'selesai_magang' => 'nullable|date',

            // ===== PERINGATAN =====
            'nomor_surat'   => 'required_if:jenis,peringatan|string',
            'keterangan_sp' => 'required_if:jenis,peringatan|string',
            'isi_sp'        => 'required_if:jenis,peringatan|string',
            'status_sp'     => 'nullable|in:SP1,SP2,SP3',
        ];
    }

    public function updateRules(): array
    {
        return [
            'nomor_surat'   => 'sometimes|string',
            'keterangan_sp' => 'required|string',
            'isi_sp'        => 'required|string',
            'status_sp'     => 'required|in:SP1,SP2,SP3',
        ];
    }

    public function messages(): array
    {
        return [
            'jenis.required' => 'Jenis surat wajib diisi',
            'jenis.in'       => 'Jenis surat tidak valid',

            'id_perusahaan.required_if' => 'Perusahaan wajib diisi untuk surat penerimaan',
            'nama.required_if'          => 'Nama wajib diisi untuk surat penerimaan',
            'jurusan.required_if'       => 'Jurusan wajib diisi untuk surat penerimaan',

            'nomor_surat.required_if'   => 'Nomor surat wajib diisi untuk surat peringatan',
            'keterangan_sp.required_if' => 'Keterangan SP wajib diisi',
            'isi_sp.required_if'        => 'Isi SP wajib diisi',
        ];
    }
}
