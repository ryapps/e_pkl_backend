<?php

namespace App\Http\Handlers;

use App\Helpers\Api;
use App\Interfaces\JadwalPresentasiInterface;
use App\Interfaces\PresentasiInterface;
use App\Interfaces\RouteInterface;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

namespace App\Http\Handlers;

use App\Interfaces\JadwalPresentasiInterface;
use App\Interfaces\PresentasiInterface;

class PresentasiHandler
{
    protected JadwalPresentasiInterface $jadwalRepo;
    protected PresentasiInterface $presenntasiInterface;

    public function __construct(JadwalPresentasiInterface $jadwalRepo, PresentasiInterface $presentasiInterface)
    {
        $this->jadwalRepo = $jadwalRepo;
        $this->presenntasiInterface = $presentasiInterface;
    }

    public function createJadwalPresentasi(string $idMentor, array $data)
    {
        // Susun payload
        $payload = [
            'id_mentor'     => $idMentor,
            'tanggal'       => $data['tanggal'],
            'waktu_mulai'   => $data['waktu_mulai'],
            'waktu_selesai' => $data['waktu_selesai'],
            'kuota'         => $data['kuota'],
            'tipe'          => $data['tipe'],
            'link_zoom'     => $data['tipe'] === 'online'  ? ($data['link_zoom'] ?? null)  : null,
            'lokasi'        => $data['tipe'] === 'offline' ? ($data['lokasi'] ?? null)     : null,
            'status'        => 'dijadwalkan',
        ];

        // Simpan via repository
        return $this->jadwalRepo->create($payload);
    }

    public function getJadwalForPeserta($idPeserta)
    {
        $jadwal = $this->presenntasiInterface->getJadwalForPesertaByDivisi($idPeserta);

        $today = date('Y-m-d');

        foreach ($jadwal as $item) {

            if ($item->tanggal < $today) {
                $item->status = 'selesai';
            } else {
                $item->status = 'dijadwalkan';
            }

        }

        return $jadwal;
    }

    
}
