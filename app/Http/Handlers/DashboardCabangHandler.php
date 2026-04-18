<?php

namespace App\Http\Handlers;

use App\Repositories\DashboardRepository;
use App\Repositories\JamKantorRepository;
use Illuminate\Support\Facades\Auth;


class DashboardCabangHandler
{
    protected DashboardRepository $repo;
    protected JamKantorRepository $jamRepo;

    public function __construct(DashboardRepository $repo, JamKantorRepository $jamRepo)
    {
        $this->repo = $repo;
        $this->jamRepo = $jamRepo;
    }
    /**
     * Handle dashboard cabang
     */
    public function handle(int $cabangId, ?int $tahun = null): array
    {
        $tahun = $tahun ?? date('Y');

        return [
            'greeting' => $this->getGreeting(),
            'statistik' => $this->repo->getStatistik($cabangId, $tahun),
            'jadwal_kantor' => $this->getJadwalKantor($cabangId),
            // 'presensi_siswa' => $this->getPresensiTerbaru($cabangId), // jika mau
            'prestasi_siswa' => $this->repo->getPrestasiTerbaru($cabangId, $tahun),
            'chart_data' => [
                'peserta_per_divisi' => $this->repo->getPesertaPerDivisi($cabangId, $tahun),
                'mentor_per_divisi' => $this->repo->getMentorPerDivisi($cabangId),
            ],
            'tahun' => (string) $tahun
        ];
    }

    /**
     * Greeting user
     */
    protected function getGreeting(): array
    {
        $user = Auth::user();

        return [
            'message' => 'Selamat Datang ' . ($user->nama ?? 'User') . '!',
            'subtitle' => 'Kelola aktivitas magang dan data admin dengan mudah disini.',
            'status' => 'User'
        ];
    }
    public function getJadwalKantor(int $id_cabang): array
    {
        $jadwal = $this->jamRepo->getByCabang($id_cabang);

        return $jadwal->map(fn($j) => [
            'hari' => ucfirst($j->hari),
            'masuk' => $j->awal_masuk,
            'istirahat' => $j->awal_istirahat,
            'kembali' => $j->awal_kembali,
            'pulang' => $j->awal_pulang,
        ])->toArray();
    }
}
