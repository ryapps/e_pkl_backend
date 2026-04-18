<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatistikPesertaMagangResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return collect(range(1, 12))->map(function ($bulan) {
            $aktif = $this->resource['aktif']
                ->firstWhere('bulan', $bulan)['total'] ?? 0;

            $alumni = $this->resource['alumni']
                ->firstWhere('bulan', $bulan)['total'] ?? 0;

            return [
                'aktif' => $aktif,
                'alumni' => $alumni,
                'bulan' => $bulan,
                'total' => $aktif + $alumni,
            ];
        })->values()->toArray(); //  WAJIB array
    }
}

