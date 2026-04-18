<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request untuk update checklist revisi
 */
class UpdateChecklistRevisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'revisi_item_ids' => 'required|array|min:1',
            'revisi_item_ids.*' => 'required|integer|exists:revisi,no_urut',
            'is_checked' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'revisi_item_ids.required' => 'ID item revisi harus diisi',
            'revisi_item_ids.array' => 'ID item revisi harus berupa array',
            'revisi_item_ids.*.exists' => 'Item revisi tidak ditemukan',
            'is_checked.required' => 'Status checklist harus diisi',
            'is_checked.boolean' => 'Status checklist harus berupa true/false',
        ];
    }
}