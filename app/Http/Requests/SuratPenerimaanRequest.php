<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseFormRequest;

class SuratPenerimaanRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('jurusan')) {
            $this->merge([
                'jurusan' => strtoupper(trim($this->jurusan)),
            ]);
        }
    }

    public function rules(): array
    {
        if ($this->isUpdate()) {
            return [
                // 'nama'           => 'sometimes|string|max:100',
                // 'jurusan'        => 'sometimes|string|max:100',
                // 'pendidikan'     => 'sometimes|nullable|in:SMK,KULIAH',
                // 'selesai_magang' => 'sometimes|date',
                // 'id_perusahaan' => 'nullable|uuid',
                // 'id_cabang' => 'nullable|uuid',

                // 'id_peserta'     => 'sometimes|string|exists:peserta,id',
                // 'tanggal_terima' => 'sometimes|date',
                // 'catatan'        => 'sometimes|string',
                // 'sekolah'        => 'sometimes|string',
                // 'id_cabang'      => 'sometimes|integer|exists:cabang,id',
                // 'nama'              => 'sometimes|string|',
                // 'jurusan'           => 'sometimes|string',
                // 'nomer_surat'       => 'sometimes|string',
                // 'selesai_magang'    => 'sometimes|Date',

                'nama' => 'required|string|max:255',
                'jurusan' => 'required|string|max:100',
                'pendidikan' => 'required|in:SMK,KULIAH',
                'selesai_magang' => 'required|date',
            ];
        }

        return [
            // 'nama'           => 'required|string|max:100',
            // 'jurusan'        => 'required|string|max:100',
            // 'pendidikan'     => 'nullable|in:SMK,KULIAH',
            // 'selesai_magang' => 'required|date',
            // 'id_perusahaan' => 'nullable|uuid',
            // 'id_cabang' => 'nullable|uuid',

            // 'id_peserta'     => 'required|string|exists:peserta,id',
            // 'tanggal_terima' => 'required|date',
            // 'catatan'        => 'required|string',
            // 'sekolah'        => 'required|string',
            // 'id_cabang'      => 'required|integer|exists:cabang,id',
            // 'nama'              => 'required|string',
            // 'jurusan'           => 'required|string',
            // 'nomer_surat'       => 'required|string',
            // 'selesai_magang'    => 'required|Date',

            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:100',
            'pendidikan' => 'required|in:SMK,KULIAH',
            'selesai_magang' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            //     'id_peserta.required'     => 'Peserta wajib diisi.',
            //     'id_peserta.exists'       => 'Peserta tidak ditemukan.',
            //     'tanggal_terima.required' => 'Tanggal penerimaan wajib diisi.',
            //     'catatan.required'        => 'Catatan wajib diisi.',
            //     'sekolah.required'        => 'Sekolah wajib diisi.',
            //     'id_cabang.required'      => 'Cabang wajib diisi.',
            //     'id_cabang.exists'        => 'Cabang tidak ditemukan.',


            'nama.required'           => 'Nama wajib diisi.',
            'jurusan.required'        => 'Jurusan wajib diisi.',
            'pendidikan.in'           => 'Pendidikan hanya boleh SMK atau KULIAH.',
            'selesai_magang.required' => 'Tanggal selesai magang wajib diisi.',
            'selesai_magang.date'     => 'Tanggal selesai magang harus format tanggal yang valid.',
        ];
    }
}
