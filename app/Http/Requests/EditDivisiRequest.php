<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditDivisiRequest extends FormRequest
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
        return [
            'id_divisi' => 'required|exists:divisi,id',
            'id_mentor' => 'required|exists:mentor,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id_divisi.required' => 'Divisi wajib diisi',
            'id_divisi.exists'   => 'Divisi tidak valid',
            'id_mentor.required' => 'Mentor wajib diisi',
            'id_mentor.exists'   => 'Mentor tidak valid',
        ];
    }
}
