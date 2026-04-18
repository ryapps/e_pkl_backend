<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalMagangRequest extends FormRequest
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
            'status'   => 'required|string|in:diterima,ditolak',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'   => 'Status wajib diisi',
            'status.in'         => 'Status hanya boleh diterima atau ditolak',
        ];
    }
}
