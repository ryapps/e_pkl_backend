<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignRoleRequest extends FormRequest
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
            'id_user' => 'required|string|exists:users,id'
        ];
    }

    public function messages(): array
    {
        return [
            'id_user.required' => 'ID user wajib diisi.',
            'id_user.string' => 'ID user harus berupa teks.',
            'id_user.exists' => 'ID user tidak ditemukan dalam sistem.',
        ];
    }
}
