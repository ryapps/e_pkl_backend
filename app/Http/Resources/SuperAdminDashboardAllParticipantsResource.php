<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuperAdminDashboardAllParticipantsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'perusahaan' => [
                'total'     => $this['total_perusahaan'],
                'yesterday' => $this['yesterday_perusahaan'],
            ],
            'cabang' => [
                'total'     => $this['total_cabang'],
                'yesterday' => $this['yesterday_cabang'],
            ],
            'mitra' => [
                'total'     => $this['total_mitra'],
                'yesterday' => $this['yesterday_mitra'],
            ],
            'admin' => [
                'total'     => $this['total_admin'],
                'yesterday' => $this['yesterday_admin'],
            ],
        ];
    }
}
