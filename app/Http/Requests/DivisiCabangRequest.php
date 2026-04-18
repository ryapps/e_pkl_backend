<?php

namespace App\Http\Requests;

class DivisiCabangRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:50',
            'catatan' => 'required|string|max:100',
            'ketentuan_divisi' => 'required|string|max:1000',
            'id_cabang' => 'sometimes|uuid|exists:cabang,id',
            'kategori' => 'required|array|min:1',
            'kategori.*.id' => 'required|uuid|exists:kategori_proyek,id',
            'kategori.*.urutan' => 'required|integer|min:1',
            'foto_cover' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'tanggal' => 'nullable|date'
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama divisi wajib diisi.',
            'nama.max' => 'Nama divisi maksimal 50 karakter.',
            'catatan.required' => 'Catatan wajib diisi',
            'catatan.max' => 'Catatan maksimal 100 karakter.',
            'ketentuan_divisi.required' => 'Ketentuan_divisi wajib diisi',
            'ketentuan_divisi.max' => 'Ketentuan_divisi maksimal 1000 karakter.',
            'id_cabang.required' => 'Cabang harus dipilih.',
            'id_cabang.exists' => 'Cabang tidak ditemukan.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.*.id.required' => 'ID kategori wajib diisi.',
            'kategori.*.id.exists' => 'Kategori tidak valid.',
            'kategori.*.urutan.required' => 'Urutan kategori wajib diisi.',
            'kategori.*.urutan.integer' => 'Urutan kategori harus berupa angka.',
            'foto_cover.image' => 'File harus berupa gambar.',
            'foto_cover.mimes' => 'Format gambar harus png, jpg, jpeg.',
            'foto_cover.max' => 'Ukuran gambar maksimal 2MB.',
            'tanggal.date' => 'Format tanggal salah'
        ];
    }
}