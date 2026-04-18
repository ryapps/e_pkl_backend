<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminOnlineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $this['model'];

        return [
            'id'            => $user->id,
            'nama'          => $user->nama,
            'avatar'        => $user->avatar 
                                ? asset('storage/'.$user->avatar) 
                                : null,
            'role'          => $user->getRoleNames()->first(),
            'last_activity' => $user->last_activity,
            'status'        => $this['status'], // dari repository
        ];
    }
}
