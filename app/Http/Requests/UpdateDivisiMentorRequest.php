<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDivisiMentorRequest extends FormRequest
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
            'id_divisi' => 'required|uuid',
            'id_mentor' => 'required|uuid',
            'description' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'id_divisi.required' => 'id divisi wajib diisi',
            'id_mentor.required' => 'id mentor wajib diisi',

            'id_divisi.uuid' => 'id divisi harus berupa uuid',
            'id_mentor.uuid' => 'id mentor harus berupa uuid',
        ];
    }
}
