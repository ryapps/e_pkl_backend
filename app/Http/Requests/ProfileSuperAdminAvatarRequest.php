<?php

namespace App\Http\Requests;

use App\Models\Perusahaan;

class ProfileSuperAdminAvatarRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'avatar' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'avatar.image' => 'Avatar harus berupa file gambar.',
            'avatar.mimes' => 'Avatar hanya boleh bertipe png, jpg, atau jpeg.',
            'avatar.max'   => 'Ukuran avatar maksimal 2MB.',
        ];
    }
}
