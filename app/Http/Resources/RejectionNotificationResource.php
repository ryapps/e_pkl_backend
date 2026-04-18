<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RejectionNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'company_name' => $this->lowongan->perusahaan->user->nama,
            'position' => $this->divisi->nama,
            'applied_date' => $this->mulai ?
                Carbon::parse($this->mulai)->format('d M Y') :
                Carbon::now()->format('d M Y')
        ];
    }
}
