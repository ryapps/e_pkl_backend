<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\Divisi;
use App\Models\Mentor;
use App\Models\Magang;
use App\Models\Prestasi;
use Carbon\Carbon;

class DashboardRepository
{
    /**
     * Hitung statistik cabang
     */
    public function getStatistik(int $cabangId, int $tahun): array
    {
        $startOfYear = "{$tahun}-01-01";
        $endOfYear = "{$tahun}-12-31";

        return [
            'admin' => User::where('id_cabang_aktif', $cabangId)
                           ->where('nama', 'like', '%Admin%')
                           ->count(),
            'divisi' => Divisi::where('id_cabang', $cabangId)->count(),
            'mentor' => Mentor::where('id_cabang', $cabangId)->count(),
            'magang' => Magang::whereHas('lowongan', fn($q) => $q->where('id_cabang', $cabangId))
                              ->where('mulai', '<=', $endOfYear)
                              ->where(fn($q) => $q->whereNull('selesai')->orWhere('selesai', '>=', $startOfYear))
                              ->count(),
        ];
    }

    /**
     * Ambil prestasi terbaru
     */
    public function getPrestasiTerbaru(int $cabangId, int $tahun): array
{
    $prestasi = Prestasi::with([
        'peserta.magang.lowongan.divisi' // eager load semua relasi
    ])
    ->whereYear('tanggal_lomba', $tahun)
    ->orderBy('tanggal_lomba', 'desc')
    ->limit(10)
    ->get()
    ->map(function ($p) {
        $peserta = $p->peserta;
        $magang = $peserta->magang->first(); // ambil magang pertama
        $lowongan = optional($magang)->lowongan; // ambil lowongan

        $divisiNama = optional($lowongan->divisi)->nama ?? ''; // pastikan aman

        return [
            'id' => $p->id,
            'juara' => $p->juara,
            'nama_lomba' => $p->nama_lomba,
            'tanggal_lomba' => $p->tanggal_lomba,
            'peserta' => [
                'nama' => $peserta->nama ?? '',
                'divisi' => $divisiNama
            ]
        ];
    });

    return $prestasi->toArray();
}

    /**
     * Ambil peserta per divisi
     */
    public function getPesertaPerDivisi(int $cabangId, int $tahun): array
    {
        $startOfYear = "{$tahun}-01-01";
        $endOfYear = "{$tahun}-12-31";

        $data = Magang::with('lowongan.divisi')
            ->whereHas('lowongan', fn($q) => $q->where('id_cabang', $cabangId))
            ->where('mulai', '<=', $endOfYear)
            ->where(fn($q) => $q->whereNull('selesai')->orWhere('selesai', '>=', $startOfYear))
            ->get();

        if ($data->isEmpty()) {
            $divisi = Divisi::where('id_cabang', $cabangId)->get();
            return $divisi->map(fn($d) => [
                'divisi' => $d->nama,
                'total' => 0
            ])->toArray();
        }

        // Pastikan akses divisi nama dari lowongan
        $grouped = $data->groupBy(fn($item) => optional($item->lowongan->divisi)->nama ?? 'Unknown');

        return collect($grouped)->map(fn($items, $divisi) => [
            'divisi' => $divisi,
            'total' => $items->count()
        ])->values()->toArray();
    }

    /**
     * Ambil mentor per divisi
     */
    public function getMentorPerDivisi(int $cabangId): array
    {
        $data = Mentor::with('divisi')
            ->where('id_cabang', $cabangId)
            ->get();

        if ($data->isEmpty()) {
            return [
                'total' => 0,
                'data' => []
            ];
        }

        // Pastikan akses nama divisi dari relasi
        $grouped = $data->groupBy(fn($item) => optional($item->divisi)->nama ?? 'Unknown');

        $formatted = collect($grouped)->map(fn($items, $divisi) => [
            'divisi' => $divisi,
            'total' => $items->count()
        ])->values()->toArray();

        return [
            'total' => $formatted ? count($formatted) : 0,
            'data' => $formatted
        ];
    }
}
