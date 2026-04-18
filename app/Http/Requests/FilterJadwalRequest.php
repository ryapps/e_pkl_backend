<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterJadwalRequest extends FormRequest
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
            'view' => 'nullable|in:harian,mingguan,bulanan',
            'tanggal' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'view.in' => 'View harus salah satu dari: harian, mingguan, bulanan.',
            'tanggal.date' => 'Tanggal harus berupa format tanggal yang valid.',
        ];
    }
}
