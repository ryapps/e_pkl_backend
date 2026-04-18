<?php

namespace App\Http\Requests;

use App\Models\Mentor;
use Illuminate\Foundation\Http\FormRequest;

class MentorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // ambil id mentor dari route
        $mentorId = $this->route('mentor');
        $userId   = null;

        // jika update, ambil id user mentor
        if ($mentorId && in_array($this->method(), ['PUT', 'PATCH'])) {
            $mentor = Mentor::with('user')->find($mentorId);
            $userId = $mentor?->user?->id;
        }

        // ===============================
        // UPDATE
        // ===============================
        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            return [
                'nama'      => 'sometimes|string|max:255',
                'avatar'    => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                'telepon'   => 'sometimes|numeric|digits_between:10,13',
                'email'     => 'sometimes|email|max:255',
                'password'  => 'sometimes|string|min:6',
                'id_divisi' => 'sometimes|exists:divisi,id',
                'id_cabang' => 'sometimes|exists:cabang,id',
                'deskripsi' => 'sometimes|string|max:500',
            ];
        }

        // ===============================
        // CREATE
        // ===============================
        return [
            'nama'      => 'required|string|max:255',
            'avatar'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'telepon'   => 'required|numeric|digits_between:10,13|unique:users,telepon',
            'email'     => 'required|email|max:255|unique:users,email',
            'password'  => 'required|string|min:6',
            'id_divisi' => 'required|exists:divisi,id',
            'id_cabang' => 'sometimes|exists:cabang,id',
            'deskripsi' => 'required|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 255 karakter.',

            'avatar.required' => 'Foto wajib diunggah.',
            'avatar.image' => 'File yang diunggah harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'avatar.max' => 'Ukuran foto maksimal 2MB.',

            'telepon.required' => 'Nomor HP wajib diisi.',
            'telepon.numeric' => 'Nomor HP harus berupa angka.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',

            'id_divisi.required' => 'Divisi wajib dipilih.',
            'id_divisi.exists' => 'Divisi tidak ditemukan.',

            'id_cabang.exists' => 'Cabang tidak ditemukan.',

            'deskripsi.required' => 'Deskripsi wajib diisi.',
        ];
    }
}
