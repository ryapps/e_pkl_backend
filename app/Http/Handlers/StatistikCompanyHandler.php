<?php

namespace App\Http\Handlers;

use App\Repositories\CabangRepository;
use App\Repositories\PerusahaanRepository;
use App\Repositories\PesertaRepository;
use App\Repositories\PresensiRepository;

class StatistikCompanyHandler
{
    private CabangRepository $cabangRepo;
    private PesertaRepository $pesertaRepo;
    private PresensiRepository $presensiRepo;
    private PerusahaanRepository $perusahaanRepo;

    public function __construct(
        CabangRepository $cabangRepo,
        PesertaRepository $pesertaRepo,
        PresensiRepository $presensiRepo,
        PerusahaanRepository $perusahaanRepo
    ) {
        $this->cabangRepo = $cabangRepo;
        $this->pesertaRepo = $pesertaRepo;
        $this->presensiRepo = $presensiRepo;
        $this->perusahaanRepo = $perusahaanRepo;
    }

    public function getDashboard($idPerusahaan)
    {
        $perusahaan = $this->perusahaanRepo->findById($idPerusahaan);

      
        if (!$perusahaan) {
            throw new \Exception('Perusahaan tidak ditemukan');
        }

        return [
            'perusahaan' => [
                'nama' => $perusahaan->nama,
                'alamat' => $perusahaan->alamat,
                'deskripsi' => $perusahaan->deskripsi,
                'logo' => $perusahaan->logo,
                'is_active' => $perusahaan->is_active,
            ],

            'total_cabang' => $this->cabangRepo->countCabang($idPerusahaan),
            'total_peserta' => $this->pesertaRepo->countPeserta($idPerusahaan),

            'list_cabang' => $this->cabangRepo->getListCabangByPerusahaan($idPerusahaan),

            'statistik_peserta' => $this->pesertaRepo->statistikPeserta($idPerusahaan),
            'statistik_kehadiran' => $this->presensiRepo->statistikKehadiran($idPerusahaan),
        ];
    }
}
