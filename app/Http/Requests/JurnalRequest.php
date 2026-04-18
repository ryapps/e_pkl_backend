<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JurnalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = in_array($this->method(), ['PUT']);
        return [
            'judul' => ($isUpdate ? 'sometimes' : 'required') . '|string',
            'deskripsi' => ($isUpdate ? 'sometimes' : 'required') . '|string',
            'bukti' => ($isUpdate ? 'sometimes' : 'required') . '|image|mimes:jpg,jpeg,png',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul wajib diisi.',
            'judul.string' => 'Judul harus berupa teks.',

            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',

            'bukti.required' => 'Bukti wajib diunggah.',
            'bukti.image' => 'Bukti harus berupa gambar.',
            'bukti.mimes' => 'Bukti hanya boleh berformat JPG, PNG, atau JPEG.',
        ];
    }
}
