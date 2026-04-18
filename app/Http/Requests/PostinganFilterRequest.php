<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostinganFilterRequest extends FormRequest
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
            'tanggal_from' => 'nullable|date',
            'tanggal_to'   => 'nullable|date|after_or_equal:tanggal_from',
            'tag'          => 'nullable|string', // single tag (nama) untuk filter
            'offset'       => 'nullable|integer|min:0',
            'limit'        => 'nullable|integer|min:1|max:100',
        ];
    }
}
