<?php

namespace App\Repositories;

use App\Interfaces\PresensiInterface;
use App\Models\Presensi;

class PresensiRepository implements PresensiInterface
{
    public function statistikKehadiran($perusahaanId)
    {
        // Eager load relasi peserta.cabang
        $records = Presensi::with(['peserta.cabang'])
            ->whereHas('peserta.cabang', function ($q) use ($perusahaanId) {
                $q->where('id_perusahaan', $perusahaanId);
            })
            ->get();
        // Group berdasarkan bulan
        return $records->groupBy(function ($item) {
            return $item->tanggal->format('n');
        })
        ->map(function ($group, $bulan) {
            return (object) [
                'bulan' => (int) $bulan,
                'hadir' => $group->where('status', 'hadir')->count(),
                'izin' => $group->where('status', 'izin')->count(),
                'tidak_hadir' => $group->where('status', 'alfa')->count(),
            ];
        })
        ->sortBy('bulan')
        ->values();
    }
}
