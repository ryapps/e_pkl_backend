<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class PerusahaanRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = auth()->user();
        // Ambil id user (karena validasi unique ada di tabel users, bukan perusahaan)
        $userId = $user ? $user->id : null;

        if ($this->method() == "PUT") {
            return [
                'nama_penanggung_jawab' => 'sometimes|string',
                'nomor_penanggung_jawab' => 'sometimes|numeric|digits_between:10,13',
                'email_penanggung_jawab' => 'sometimes|email',
                'jabatan_penanggung_jawab' => 'sometimes|string',
                'nama' => 'sometimes|string',
                'tanggal_berdiri' => 'sometimes|date',
                'deskripsi' => 'sometimes|string',
                'telepon' => [
                    'sometimes',
                    'numeric',
                    'digits_between:10,13',
                    Rule::unique('users', 'telepon')->ignore($userId),
                ],
                'provinsi' => 'sometimes|string',
                'kota' => 'sometimes|string',
                'kecamatan' => 'sometimes|string',
                'kode_pos' => 'sometimes|string',
                'email' => [
                    'sometimes',
                    'string',
                    Rule::unique('users', 'email')->ignore($userId),
                ],
                'alamat' => 'sometimes|string',
                'website' => 'sometimes|url',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'legalitas_perusahaan' => 'nullable|image|mimes:png,jpeg,jpg|max:2048',
                'npwp_perusahaan' => 'nullable|image|mimes:png,jpeg,jpg|max:2048',
                'profil_background' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ];
        }

        return [
            'nama_penanggung_jawab' => 'required|string',
            'nomor_penanggung_jawab' => 'required|numeric|digits_between:10,13',
            'email_penanggung_jawab' => 'required|email',
            'jabatan_penanggung_jawab' => 'required|string',
            'nama' => 'required|string',
            'tanggal_berdiri' => 'required|date',
            'deskripsi' => 'nullable|string',
            'telepon' => 'required|numeric|digits_between:10,13|unique:users,telepon',
            'provinsi' => 'required|string',
            'kota' => 'required|string',
            'kecamatan' => 'required|string',
            'kode_pos' => 'required|string',
            'alamat' => 'required|string',
            'website' => 'required|url',
            'email' => 'sometimes|string|unique:users,email',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'legalitas_perusahaan' => 'nullable|image|mimes:png,jpeg,jpg|max:2048',
            'npwp_perusahaan' => 'nullable|image|mimes:png,jpeg,jpg|max:2048',
            'profil_background' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi.',
            'nama_penanggung_jawab.string'   => 'Nama penanggung jawab harus berupa teks.',

            'nomor_penanggung_jawab.required'        => 'Nomor penanggung jawab wajib diisi.',
            'nomor_penanggung_jawab.numeric'         => 'Nomor penanggung jawab harus berupa angka.',
            'nomor_penanggung_jawab.digits_between'  => 'Nomor penanggung jawab harus terdiri dari 10 sampai 13 digit.',

            'email_penanggung_jawab.required' => 'Email penanggung jawab wajib diisi.',
            'email_penanggung_jawab.email'    => 'Format email penanggung jawab tidak valid.',

            'jabatan_penanggung_jawab.required' => 'Jabatan penanggung jawab wajib diisi.',
            'jabatan_penanggung_jawab.string'   => 'Jabatan penanggung jawab harus berupa teks.',

            'nama.required' => 'Nama perusahaan wajib diisi.',
            'nama.string'   => 'Nama perusahaan harus berupa teks.',

            'tanggal_berdiri.required' => 'Tanggal berdiri perusahaan wajib diisi.',
            'tanggal_berdiri.date'     => 'Tanggal berdiri perusahaan harus berupa format tanggal yang valid.',

            'deskripsi.string' => 'Deskripsi perusahaan harus berupa teks.',

            'telepon.required'       => 'Nomor telepon perusahaan wajib diisi.',
            'telepon.numeric'        => 'Nomor telepon perusahaan harus berupa angka.',
            'telepon.digits_between' => 'Nomor telepon perusahaan harus terdiri dari 10 sampai 13 digit.',
            'telepon.unique'         => 'Nomor telepon perusahaan sudah terdaftar.',

            'email.unique' => 'Email perusahaan sudah terdaftar.',

            'provinsi.required' => 'Provinsi wajib diisi.',
            'provinsi.string'   => 'Provinsi harus berupa teks.',

            'kota.required' => 'Kota wajib diisi.',
            'kota.string'   => 'Kota harus berupa teks.',

            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kecamatan.string'   => 'Kecamatan harus berupa teks.',

            'kode_pos.required' => 'Kode pos wajib diisi.',
            'kode_pos.string'   => 'Kode pos harus berupa teks.',

            'alamat.required' => 'Alamat perusahaan wajib diisi.',
            'alamat.string'   => 'Alamat perusahaan harus berupa teks.',

            'website.required' => 'Website perusahaan wajib diisi.',
            'website.url'      => 'Format URL website tidak valid.',

            'avatar.image' => 'Avatar harus berupa file gambar.',
            'avatar.mimes' => 'Avatar harus berformat JPG, JPEG, atau PNG.',
            'avatar.max'   => 'Ukuran avatar maksimal 2 MB.',

            'legalitas_perusahaan.image' => 'Legalitas perusahaan harus berupa file gambar.',
            'legalitas_perusahaan.mimes' => 'Legalitas perusahaan harus berformat JPG, JPEG, atau PNG.',
            'legalitas_perusahaan.max'   => 'Ukuran legalitas perusahaan maksimal 2 MB.',

            'npwp_perusahaan.image' => 'NPWP perusahaan harus berupa file gambar.',
            'npwp_perusahaan.mimes' => 'NPWP perusahaan harus berformat JPG, JPEG, atau PNG.',
            'npwp_perusahaan.max'   => 'Ukuran NPWP perusahaan maksimal 2 MB.',

            'profil_background.image' => 'Background profil harus berupa file gambar.',
            'profil_background.mimes' => 'Background profil harus berformat JPG, JPEG, atau PNG.',
            'profil_background.max'   => 'Ukuran background profil maksimal 2 MB.',
        ];
    }
}
