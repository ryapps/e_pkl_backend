<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatistikKehadiranResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // $this->resource = Collection dari repository
        return collect(range(1, 12))->map(function ($bulan) {
            $data = collect($this->resource)
                ->firstWhere('bulan', $bulan);

            return [
                'bulan' => $bulan,
                'hadir' => $data['hadir'] ?? 0,
                'izin'  => $data['izin'] ?? 0,
                'alfa'  => $data['alfa'] ?? 0,
            ];
        })->values()->toArray();
    }
}
