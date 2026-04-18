<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileSuperAdminResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'avatar' => $this->avatar ? asset('storage/' . $this->avatar) : null,
            'email' => $this->email,
            'username' => $this->nama,
            'terakhir edit' => $this->updated_at,
        ];
    }
}
