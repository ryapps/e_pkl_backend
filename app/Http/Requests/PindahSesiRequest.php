<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PindahSesiRequest extends FormRequest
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
            'to_sesi'   => 'required|uuid|different:from_sesi_id|exists:sesi,id',
        ];
    }
}
