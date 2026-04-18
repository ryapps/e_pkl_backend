<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfileSuperAdminUpdateResource extends JsonResource
{
    protected $warning;

    public function __construct($resource, $warning = null)
    {
        parent::__construct($resource);
        $this->warning = $warning;
    }

    public function toArray($request)
    {
        return [
            'avatar' => $this->avatar ? asset('storage/' . $this->avatar) : null,
            'email' => $this->email,
            'username' => $this->nama,
            'updated_at' => $this->updated_at
        ];
    }
}
