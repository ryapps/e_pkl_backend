<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDivisiCabangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'                   => ['sometimes', 'string', 'max:50'],
            'id_cabang'              => ['sometimes', 'exists:cabang,id'],
            'kategori_proyek'        => ['sometimes', 'array', 'min:1'],
            'kategori_proyek.*.nama' => ['required_with:kategori_proyek', 'string', 'max:50'],
            'kategori_proyek.*.urutan' => ['required_with:kategori_proyek', 'integer', 'min:1'],
            'foto_cover'             => ['sometimes', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.max'                         => 'Nama maksimal 50 karakter.',
            'id_cabang.exists'                 => 'Cabang yang dipilih tidak valid.',
            'kategori_proyek.min'              => 'Minimal harus ada 1 kategori proyek.',
            'kategori_proyek.*.nama.required_with' => 'Nama kategori proyek wajib diisi.',
            'kategori_proyek.*.nama.max'       => 'Nama kategori maksimal 50 karakter.',
            'kategori_proyek.*.urutan.required_with' => 'Urutan kategori wajib diisi.',
            'kategori_proyek.*.urutan.min'     => 'Urutan minimal adalah 1.',
            'foto_cover.image'                 => 'File harus berupa gambar.',
            'foto_cover.mimes'                 => 'Foto hanya boleh PNG, JPG, atau JPEG.',
            'foto_cover.max'                   => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}