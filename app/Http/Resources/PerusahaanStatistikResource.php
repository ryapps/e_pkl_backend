<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PerusahaanStatistikResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'perusahaan' => [
                'nama' => $this['perusahaan']['nama'] ?? null,
                'alamat' => $this['perusahaan']['alamat'] ?? null,
                'deskripsi' => $this['perusahaan']['deskripsi'] ?? null,
                'logo' => $this['perusahaan']['logo'] ?? null,
                'is_active' => $this['perusahaan']['is_active'] ?? null,
            ],

            'total_cabang' => $this['total_cabang'] ?? 0,
            'total_peserta' => $this['total_peserta'] ?? 0,

            'list_cabang' => $this['list_cabang'] ?? [],

            // bulan
            'statistik_peserta' => collect($this['statistik_peserta'] ?? [])->map(function ($item) {
                return [
                    'bulan' => $this->namaBulan($item->bulan),
                    'total' => (int) $item->total,
                ];
            }),

            'statistik_kehadiran' => collect($this['statistik_kehadiran'] ?? [])->map(function ($item) {
                return [
                    'bulan' => $this->namaBulan($item->bulan),
                    'hadir' => (int) $item->hadir,
                    'izin' => (int) $item->izin,
                    'tidak_hadir' => (int) $item->tidak_hadir,
                ];
            }),
        ];
    }

    private function namaBulan($angka)
    {
        $bulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        return $bulan[$angka] ?? '';
    }
}
