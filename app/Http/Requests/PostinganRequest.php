<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostinganRequest extends FormRequest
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
        if ($this->method() == "PUT") {
            return [
                'judul' => [
                    'sometimes',
                    'string',
                    'max:255',
                ],
                'konten' => [
                    'sometimes',
                    'string',
                ],
                'published_at' => 'sometimes|date',
                'tags' => 'sometimes|array',
                'tags.*' => ['uuid', Rule::exists('tags', 'id')],
                'foto_postingan' => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
            ];
        }
        return [
            'judul'             => 'required|string|max:255|unique:postingans,judul',
            'konten'            => 'required|string',
            'published_at'      => 'nullable|date',
            'tags'              => 'sometimes|array',
            'tags.*'            => ['sometimes', 'uuid', Rule::exists('tags', 'id'),],
            'foto_postingan'    => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required'            => 'Judul wajib diisi.',
            'judul.max'                 => 'Judul maksimal 255 karakter.',
            'judul.unique'              => 'Judul postingan sudah digunakan, silakan pilih judul lain.',
            'konten.required'           => 'Konten wajib diisi',
            'published_at.date'         => 'Format tanggal publikasi tidak valid.',
            'tags.required'             => 'Tags wajib diisi',
            'tags.array'                => 'Tags harus berupa array.',
            'tags.*.uuid'               => 'Tag harus berupa UUID yang valid.',
            'tags.*.exists'             => 'Tag tidak ditemukan dalam database.',
            'foto_postingan.required'   => 'Foto postingan wajib diisi',
            'foto_postingan.image'      => 'File foto harus berupa gambar.',
            'foto_postingan.mimes'      => 'Foto hanya boleh berformat: jpg, jpeg, atau png.',
            'foto_postingan.max'        => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
