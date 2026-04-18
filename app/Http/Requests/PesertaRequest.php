<?php

namespace App\Http\Requests;


class PesertaRequest extends BaseFormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if($this->method() == 'PUT') {
            return [
                'nama' => 'sometimes|string|max:255',
                'telepon' => 'sometimes|string|max:15|regex:/^[0-9]+$/|min_digits:10|max_digits:15|unique:users,telepon,' . auth('sanctum')->user()->id . ',id',
                'alamat' => 'sometimes|string|max:255',
                'tempat_lahir' => 'sometimes|string|max:255',
                'tanggal_lahir' => 'sometimes|date',
                'jenis_kelamin' => 'sometimes|in:L,P',
                'nisn' => 'sometimes|string|max:50',
                'sekolah' => 'sometimes|string',
                'jurusan' => 'sometimes|string',
                'profile' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'cv' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
            ];
        }
        return [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'telepon' => 'required|string|max:15|regex:/^[0-9]+$/|min_digits:10|max_digits:12|unique:users,telepon',
            'nisn' => 'required|string|max:50',
            'sekolah' => 'required|string',
            'jurusan' => 'required|string',
            'profile' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'cv' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'after' => ':attribute harus setelah :date.',
            'telepon.regex' => 'Nomor telepon tidak valid.',
        ];
    }
}
