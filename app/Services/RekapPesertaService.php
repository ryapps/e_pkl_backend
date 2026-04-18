<?php

namespace App\Services;

use App\Interfaces\JurnalInterface;
use App\Interfaces\MagangInterface;
use App\Interfaces\PesertaInterface;
use App\Interfaces\RekapKehadiranInterface;

class RekapPesertaService
{
    private JurnalInterface $jurnalInterface;
    private MagangInterface $magangInterface;
    private RekapKehadiranInterface $rekapKehadiranInterface;
    private PesertaInterface $pesertaInterface;
    private PesertaService $pesertaService;

    public function __construct(MagangInterface $magangInterface, JurnalInterface $jurnalInterface, RekapKehadiranInterface $rekapKehadiranInterface, PesertaInterface $pesertaInterface, PesertaService $pesertaService)
    {
        $this->jurnalInterface = $jurnalInterface;
        $this->magangInterface = $magangInterface;
        $this->rekapKehadiranInterface = $rekapKehadiranInterface;
        $this->pesertaInterface = $pesertaInterface;
        $this->pesertaService = $pesertaService;
    }

   public function simpanRekap()
{
    $peserta = auth('sanctum')->user()->peserta;

    // Kalau peserta belum ada, kembalikan null
    if (!$peserta) {
        return null;
    }

    $magang = $peserta->magangTerbaru;

    // Ambil data kehadiran, pakai array kosong kalau tidak ada
    $kehadiran = $this->rekapKehadiranInterface->findOrCreateByPeserta($peserta->id);

    // Ambil nama perusahaan & divisi, default '-' kalau belum ada
    $perusahaan = $magang?->lowongan?->perusahaan?->nama ?? '-';
    $avatar = $magang?->lowongan?->perusahaan?->user?->avatar?? '-';
    $divisi     = $magang?->lowongan?->divisi?->nama ?? '-';

    // Ambil route peserta kalau magang ada, else array kosong
    $route = $magang?->route ?? [];

    // Kalau peserta belum magang atau tanggal mulai belum ada, jurnal dikosongkan
    if (!$magang || !$magang->mulai) {
        return [
            'kehadiran' => $kehadiran,
            'magang' => [
                'perusahaan' => $perusahaan,
                'avatar' => $avatar,
                'divisi' => $divisi,
            ],
            'route' => $route,
            'jurnal' => [],
        ];
    }

    $bulanMulaiMagang = (int) date('m', strtotime($magang->mulai));
    $tahunMulaiMagang = (int) date('Y', strtotime($magang->mulai));

    $bulanSekarang = (int) date('m');
    $tahunSekarang = (int) date('Y');

    $jurnalPerTahun = [];

    // Loop dari bulan mulai magang sampai bulan sekarang
    for ($bulan = $bulanMulaiMagang; $bulan <= $bulanSekarang; $bulan++) {
        $rekapJurnal = $this->jurnalInterface->hitungJurnalPerBulan(
            $peserta->id,
            $bulan,
            $tahunSekarang
        );

        $jurnalPerTahun[] = [
            'bulan' => $bulan,
            'jurnal_terisi' => $rekapJurnal['jurnal_terisi'] ?? 0,
            'jurnal_tidak_terisi' => $rekapJurnal['jurnal_tidak_terisi'] ?? 0,
        ];
    }

    return [
        'kehadiran' => $kehadiran,
        'magang' => [
            'perusahaan' => $perusahaan,
            'avatar' => $avatar,
            'divisi' => $divisi,
        ],
        'route' => $route,
        'jurnal' => $jurnalPerTahun,
    ];
}


}


