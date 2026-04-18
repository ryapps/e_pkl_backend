<?php

namespace App\Http\Requests;

use App\Models\AdminPerusahaan;
use Illuminate\Foundation\Http\FormRequest;

class AdminPerusahaanRequest extends BaseFormRequest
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
        $adminId = $this->route('admin');

        $userId = null;
        if ($adminId && $this->method() === 'PUT' || $this->method() === 'PATCH') {
            $admin = AdminPerusahaan::with('user')->find($adminId);
            $userId = $admin?->user?->id;
        }

        if ($this->method() === 'PUT' || $this->method() === 'PATCH') {
            return [
                'nama' => 'sometimes|string|max:255',
                'email' => 'sometimes|string|email|max:255|unique:users,email,' . $userId,
                'password' => 'sometimes|string',
                'telepon' => 'sometimes|numeric|digits_between:10,12|unique:users,telepon,' . $userId,
                'avatar' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                // 'id_divisi' => 'sometimes|exists:divisi,id',
                'deskripsi' => 'sometimes|string|max:500',
            ];
        }

        return [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string',
            'telepon' => 'required|numeric|digits_between:10,12|unique:users,telepon',
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            // 'id_divisi' => 'required|exists:divisi,id',
            'deskripsi' => 'required|string|max:500',
        ];
    }

}
