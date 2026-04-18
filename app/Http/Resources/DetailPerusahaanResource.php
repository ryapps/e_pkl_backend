<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailPerusahaanResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
            $superadmin = Auth::user();
        return [
            'perusahaan' => [
                'nama_user_login' => $superadmin?->nama,
                'nama_perusahaan' => $this->nama,
                'provinsi' => $this->provinsi,
                'avatar' => $this->user?->avatar,
                'kota' => $this->kota,
                'is_active' => $this->is_active,
            ],
            'total' => [
                'cabang' => $this->total_cabang ?? 0,
                'peserta' => $this->total_peserta ?? 0,
            ],
            ];
    }
}
