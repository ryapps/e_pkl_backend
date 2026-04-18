<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MentorJadwalPresentasiRequest extends BaseFormRequest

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
        if ($this->isUpdate()) {
            return [
            'status' => 'required|in:dijadwalkan,selesai',
        ];
        }
        return [
            'status' => 'required|string|in:dijadwalkan,selesai',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status presentasi harus diisi.',
            'status.string' => 'Berupa teks',
            'status.in' => 'Status hanya boleh bernilai offline atau online.',
        ];
    }
}

