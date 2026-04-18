<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRiwayatPresentasiRequest extends FormRequest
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
            "status" => "required|boolean",
        ];
    }

    public function messages(): array
    {
        return [
            "status.required" => "Status wajib diisi",
            "status.boolean"  => "Status harus berupa true/false atau 1/0",
        ];
    }
}
