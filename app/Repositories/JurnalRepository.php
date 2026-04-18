<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\JurnalInterface;
use App\Models\Jurnal;
use Illuminate\Support\Facades\DB;

use App\Models\Peserta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class JurnalRepository implements JurnalInterface
{
    /***
     * Base query for jurnal
     */
    public function getAllJurnal(array $filters = [])
    {
        $query = Jurnal::with(['peserta.user', 'perusahaan', 'peserta']);

        // HANDLE STATUS
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'Mengisi') {
                $query->where(function ($q) {
                    $q->whereNotNull('judul')->where('judul', '!=', '')
                        ->orWhereNotNull('deskripsi')->where('deskripsi', '!=', '');
                });
            } elseif ($filters['status'] === 'Tidak Mengisi') {
                $query->where(function ($q) {
                    $q->whereNull('judul')->orWhere('judul', '')
                        ->whereNull('deskripsi')->orWhere('deskripsi', '');
                });
            }
        }

        $filtersForHelper = $filters;
        unset($filtersForHelper['status'], $filtersForHelper['relations']);

        $query->where(function ($q) use ($filtersForHelper) {
            $filtersForHelper['relations'] = [
                'peserta' => ['sekolah'],
            ];

            QueryFilterHelper::applyFilters(
                $q,
                $filtersForHelper,
                ['judul', 'deskripsi']
            );
        });

        QueryFilterHelper::applySorting(
            $query,
            $filters,
            defaultSort: 'tanggal',
            defaultDirection: 'desc'
        );

        return $query->paginate($filters['per_page'] ?? 10);
    }

    public function hitungJurnal7Hari()
    {
        $totalPeserta = Peserta::count();
        // 7 hari Senin sampai Minggu
        $hariIndo = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];

        $hasil = [];

        for ($i = 0; $i < 7; $i++) {
            $tanggal = now()->startOfWeek()->addDays($i)->toDateString();

            $mengisi = Jurnal::whereDate('tanggal', $tanggal)
                ->distinct('id_peserta')
                ->count('id_peserta');

            $tidakMengisi = $totalPeserta - $mengisi;

            $hasil[] = [
                'hari' => $hariIndo[$i],
                'mengisi' => $mengisi,
                'tidak_mengisi' => $tidakMengisi,
            ];
        }
        return $hasil;
    }

    public function findByPesertaAndTanggal($idPeserta, $tanggal)
    {
        return Jurnal::where('id_peserta', $idPeserta)
            ->whereDate('tanggal', $tanggal)
            ->first();
    }

    public function getAllJurnalByPeserta(array $filters = [])
    {
        $query = Jurnal::with(['peserta.user', 'perusahaan', 'peserta'])->where('id_peserta', auth()->user()->peserta->id);

        // HANDLE STATUS
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'Mengisi') {
                $query->where(function ($q) {
                    $q->whereNotNull('judul')->where('judul', '!=', '')
                        ->orWhereNotNull('deskripsi')->where('deskripsi', '!=', '');
                });
            } elseif ($filters['status'] === 'Tidak Mengisi') {
                $query->where(function ($q) {
                    $q->whereNull('judul')->orWhere('judul', '')
                        ->whereNull('deskripsi')->orWhere('deskripsi', '');
                });
            }
        }

        $filtersForHelper = $filters;
        unset($filtersForHelper['status'], $filtersForHelper['relations']);

        $query->where(function ($q) use ($filtersForHelper) {
            $filtersForHelper['relations'] = [
                'peserta' => ['sekolah'],
            ];

            QueryFilterHelper::applyFilters(
                $q,
                $filtersForHelper,
                ['judul', 'deskripsi']
            );
        });

        QueryFilterHelper::applySorting(
            $query,
            $filters,
            defaultSort: 'tanggal',
            defaultDirection: 'desc'
        );

        return $query->paginate($filters['per_page'] ?? 10);
    }

    /**
     * Cari jurnal berdasarkan ID.
     */
    public function find(string $id): ?Model
    {
        return Jurnal::findOrFail($id);
    }

    public function findWithRelations(string $id): ?Model
    {
        return Jurnal::with(['peserta.user', 'perusahaan'])
            ->findOrFail($id);
    }
    /**
     * Buat jurnal baru.
     */
    public function create(array $data): ?Jurnal
    {
        return Jurnal::create($data);
    }

    /**
     * Update jurnal berdasarkan ID.
     */
    public function update(string $id, array $data): Jurnal
    {
        $jurnal = Jurnal::findOrFail($id);
        $jurnal->update($data);

        return $jurnal;
    }

    public function delete(string $id): void
    {
        Jurnal::findOrFail($id)->delete();
    }
    /**
     * Hitung total jurnal yang dimiliki satu perusahaan.
     */
    public function countByPerusahaan($id_perusahaan): int
    {
        return Jurnal::whereHas('peserta.magang.lowongan', function ($query) use ($id_perusahaan) {
            $query->where('id_perusahaan', $id_perusahaan);
        })->count();
    }

    /**
     * Hitung jumlah jurnal peserta per bulan (terisi & tidak terisi).
     */
    public function hitungJurnalPerBulan($idPeserta, $bulan, $tahun)
    {
        $jurnalTerisi = Jurnal::where('id_peserta', $idPeserta)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->count();

        $jurnalTidakTerisi = $jurnalTerisi > 0 ? 0 : 1;

        return [
            'jurnal_terisi' => $jurnalTerisi,
            'jurnal_tidak_terisi' => $jurnalTidakTerisi,
        ];
    }

    /**
     * Ambil rekap jurnal 7 hari terakhir untuk beberapa peserta.
     */
    public function getRekapJurnalByPeserta(array $idPeserta)
    {
        return Jurnal::select(DB::raw('DATE(created_at) as tanggal'), 'id_peserta', 'judul')
            ->whereIn('id_peserta', $idPeserta)
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->get();
    }

    // statistik jurnal by detail peserta magang cabang
    public function getStatistikJurnalByPesertaCabang(mixed $idPeserta, string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $startYear = (int) $start->format('Y');
        $endYear = (int) $end->format('Y');

        $years = range($startYear, $endYear);

        return collect($years)->map(function ($year) use ($idPeserta, $start, $end) {

            $yearStart = max(Carbon::parse("$year-01-01"), $start);
            $yearEnd = min(Carbon::parse("$year-12-31"), $end);

            // list bulan dalam range tahun tsb
            $months = range(
                (int) $yearStart->format('m'),
                (int) $yearEnd->format('m')
            );

            // statistik per bulan
            $monthStats = collect($months)->map(function ($month) use ($idPeserta, $year, $start, $end) {

                $monthStart = Carbon::parse("$year-$month-01");
                $monthEnd = $monthStart->copy()->endOfMonth();

                // pastikan tetap dalam range global
                if ($monthStart < $start)
                    $monthStart = $start->copy();
                if ($monthEnd > $end)
                    $monthEnd = $end->copy();

                // list semua hari
                $allDays = [];
                for ($date = $monthStart->copy(); $date->lte($monthEnd); $date->addDay()) {
                    $allDays[] = $date->toDateString();
                }

                // hari yang diisi (query 1x per bulan saja)
                $filledDays = Jurnal::where('id_peserta', $idPeserta)
                    ->whereBetween('tanggal', [$monthStart, $monthEnd])
                    ->pluck('tanggal')
                    ->map(fn($d) => Carbon::parse($d)->toDateString())
                    ->toArray();

                return [
                    'month' => Carbon::parse("$year-$month-01")->translatedFormat('F'),
                    'mengisi_jurnal' => count($filledDays),
                    'tidak_mengisi_jurnal' => count(array_diff($allDays, $filledDays)),
                ];
            });

            return [
                'year' => $year,
                'months' => $monthStats,
            ];
        })->toArray();
    }
}
