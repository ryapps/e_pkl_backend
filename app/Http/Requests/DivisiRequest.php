<?php

namespace App\Http\Requests;

class DivisiRequest extends BaseFormRequest
{
    public function rules(): array
    {
        $rules = [
            'nama' => 'required|string|max:50',
            'catatan' => 'required|string|max:100',
            'ketentuan_divisi' => 'required|string|max:1000',
            'id_cabang' => 'sometimes|uuid|exists:cabang,id',
            'id_perusahaan' => 'sometimes|uuid|exists:perusahaan,id',
            'kategori' => 'required|array|min:1',
            'kategori.*.id' => 'required|uuid|exists:kategori_proyek,id',
            'kategori.*.urutan' => 'required|integer|min:1',
            // 'tgl' => 'nullable|date',
            'foto_cover' => 'nullable|image|mimes:png,jpg,jpeg|max:5120',
        ];

        if ($this->isUpdate()) {
            foreach ($rules as $key => $rule) {
                $rules[$key] = str_replace('required', 'sometimes', $rule);
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama divisi wajib diisi.',
            'nama.max' => 'Nama divisi maksimal 50 karakter.',
            // 'id_cabang.required' => 'Cabang harus dipilih.',
            'id_cabang.exists' => 'Cabang tidak ditemukan.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.*.id.required' => 'ID kategori wajib diisi.',
            'kategori.*.id.exists' => 'Kategori tidak valid.',
            'kategori.*.urutan.required' => 'Urutan kategori wajib diisi.',
            'kategori.*.urutan.integer' => 'Urutan kategori harus berupa angka.',
            'foto_cover.image' => 'File harus berupa gambar.',
            'foto_cover.mimes' => 'Format gambar harus png, jpg, jpeg.',
            'foto_cover.max' => 'Ukuran gambar maksimal 5MB.',
        ];
    }
}
