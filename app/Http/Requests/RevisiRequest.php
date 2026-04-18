<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RevisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');
        $rule = $isUpdate ? 'sometimes' : 'required';

        return [
            'id_peserta' => $rule . '|uuid|exists:peserta,id',
            'id_route' => $rule . '|uuid|exists:route,id',
            'tahap_revisi' => $rule . '|string|max:50',
            'no_urut' => $rule . '|integer|min:1',
            'revisi_text' => $rule . '|string',
            'is_checked' => 'nullable|boolean',
            'checked_by' => 'nullable|uuid|exists:users,id',
            'checked_at' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            // id_peserta
            'id_peserta.required' => 'ID peserta harus diisi',
            'id_peserta.uuid' => 'ID peserta harus berupa UUID yang valid',
            'id_peserta.exists' => 'Peserta tidak ditemukan',

            // id_route
            'id_route.required' => 'ID route harus diisi',
            'id_route.uuid' => 'ID route harus berupa UUID yang valid',
            'id_route.exists' => 'Route tidak ditemukan',

            // tahap_revisi
            'tahap_revisi.required' => 'Tahap revisi harus diisi',
            'tahap_revisi.string' => 'Tahap revisi harus berupa text',
            'tahap_revisi.max' => 'Tahap revisi maksimal 50 karakter',

            // nomor_urut
            'nomor_urut.required' => 'Nomor urut harus diisi',
            'nomor_urut.integer' => 'Nomor urut harus berupa angka',
            'nomor_urut.min' => 'Nomor urut minimal 1',

            // revisi_text
            'revisi_text.required' => 'Teks revisi harus diisi',
            'revisi_text.string' => 'Teks revisi harus berupa text',

            // is_checked
            'is_checked.boolean' => 'Status checked harus berupa true/false',

            // checked_by
            'checked_by.uuid' => 'ID checker harus berupa UUID yang valid',
            'checked_by.exists' => 'User checker tidak ditemukan',

            // checked_at
            'checked_at.date' => 'Tanggal checked harus berupa format tanggal yang valid',
        ];
    }
}