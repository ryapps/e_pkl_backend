<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DashboardCabangResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'greeting' => $this['greeting'] ?? [
                'message' => '',
                'subtitle' => '',
                'status' => ''
            ],
            'statistik' => $this['statistik'] ?? [
                'admin' => 0,
                'divisi' => 0,
                'mentor' => 0,
                'magang' => 0
            ],
            'jadwal_kantor' => collect($this['jadwal_kantor'] ?? [])->map(function($jadwal) {
                return [
                    'hari' => $jadwal['hari'] ?? $jadwal->hari ?? '',
                    'masuk' => substr($jadwal['masuk'] ?? $jadwal->masuk ?? '00:00', 0, 5),
                    'istirahat' => substr($jadwal['istirahat'] ?? $jadwal->istirahat ?? '00:00', 0, 5),
                    'kembali' => substr($jadwal['kembali'] ?? $jadwal->kembali ?? '00:00', 0, 5),
                    'pulang' => substr($jadwal['pulang'] ?? $jadwal->pulang ?? '00:00', 0, 5),
                ];
            })->toArray(),
            'prestasi_siswa' => collect($this['prestasi_siswa'] ?? [])->map(function($prestasi) {
    $peserta = $prestasi['peserta'] ?? ($prestasi->peserta ?? null);

    $divisi = '';
    if ($peserta) {
        $divisi = $peserta['divisi'] ?? ($peserta->divisi ?? '');
    }

    return [
        'id' => $prestasi['id'] ?? ($prestasi->id ?? null),
        'juara' => $prestasi['juara'] ?? ($prestasi->juara ?? ''),
        'nama_lomba' => $prestasi['nama_lomba'] ?? ($prestasi->nama_lomba ?? ''),
        'tanggal_lomba' => $prestasi['tanggal_lomba'] ?? ($prestasi->tanggal_lomba ?? ''),
        'peserta' => [
            'nama' => $peserta['nama'] ?? ($peserta->nama ?? ''),
            'divisi' => $divisi
        ]
    ];
})->toArray(),

            'chart_data' => [
                'peserta_per_divisi' => $this['chart_data']['peserta_per_divisi'] ?? [],
                'mentor_per_divisi' => $this['chart_data']['mentor_per_divisi'] ?? [
                    'total' => 0,
                    'data' => []
                ]
            ],
            'tahun' => $this['tahun'] ?? date('Y'),
        ];
    }
}