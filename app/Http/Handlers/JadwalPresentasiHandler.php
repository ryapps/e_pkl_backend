<?php

namespace App\Http\Handlers;

use App\Helpers\Api;
use Illuminate\Support\Str;
use App\Models\JadwalPresentasi;
use App\Interfaces\RouteInterface;
use Illuminate\Support\Facades\DB;
use App\Interfaces\PresentasiInterface;
use App\Repositories\PresensiRepository;
use App\Repositories\PresentasiRepository;
use App\Interfaces\JadwalPresentasiInterface;
use App\Repositories\JadwalPresentasiRepository;
use Google\Service\MigrationCenterAPI\PayloadFile;

class JadwalPresentasiHandler
{

    private JadwalPresentasiInterface $jadwalPresentasiInterface;
    private PresentasiInterface $presentasiInterface;
    private PresentasiRepository $repo;
    private JadwalPresentasiRepository $jadwalPresentasiRepository;
    private RouteInterface $routeInterface; 

    public function __construct(JadwalPresentasiRepository $jadwalPresentasiRepository, JadwalPresentasiInterface $jadwalPresentasiInterface,  PresentasiInterface $presentasiInterface, PresentasiRepository $presentasiRepository,RouteInterface $routeInterface)
    {
        // $this->repo = $repo;
        $this->jadwalPresentasiInterface = $jadwalPresentasiInterface;
        $this->presentasiInterface = $presentasiInterface;
        $this->repo = $presentasiRepository;
        $this->jadwalPresentasiRepository = $jadwalPresentasiRepository;
        $this->routeInterface = $routeInterface;
    }
    // ini yang bisa create peserta bukan mentor
    public function createJadwalPresentasi(array $data,)
    {
        $data['id'] = Str::uuid();
        $mulai = strtotime($data['tanggal'].' '.$data['waktu_mulai']);
        $selesai = strtotime($data['tanggal'].' '.$data['waktu_selesai']);
        $now = time();

        if ($now < $mulai) {
            $data['status'] = 'dijadwalkan';
        } else {
            $data['status'] = 'selesai';
        }

        return $this->jadwalPresentasiRepository->create($data);
    }

    public function updateJadwalPresentasi(string $id, array $data)
    {
        // Cari jadwal presentasi
        $jadwal = $this->jadwalPresentasiRepository->findUpdate($id);
        if (!$jadwal) {
            throw new \Exception('Jadwal presentasi tidak ditemukan');
        }

        // Update jadwal
        $jadwal->update($data);
       
        // Update presentasi terkait (misal projek atau peserta)
        if (!empty($data['projek']) || !empty($data['id_peserta'])) {
            foreach ($jadwal->presentasi as $presentasi) {
                $presentasi->update([
                    'projek' => $data['projek'] ?? $presentasi->projek,
                    'id_peserta' => $data['id_peserta'] ?? $presentasi->id_peserta,
                ]);
            }
            // $presentasi = $jadwal->presentasi()->first(); // atau loop jika lebih dari satu
            // if ($presentasi) {
            //     $presentasi->update([
            //         'projek' => $data['projek'] ?? $presentasi->projek,
            //         'id_peserta' => $data['id_peserta'] ?? $presentasi->id_peserta,
            //     ]);
            }

        return $jadwal;
    }

    public function updateStatusByMentor(string $id, string $status)
    {
        // $id_mentor = auth()->user()->mentor->id;

        $jadwal = $this->jadwalPresentasiRepository->find($id);

        // if ($jadwal->id_mentor !== $id_mentor) {
        //     throw new \Exception('Bukan jadwal milik mentor ini');
        // }

        $jadwal->update([
            'status' => $status,
        ]);

        return $jadwal;
    }
    
    public function applyPresentasi(array $data,$peserta): bool
    {

        $existing = $this->presentasiInterface
            ->findByPesertaAndJadwal($peserta->id, $data['id_jadwal_presentasi']);

        if ($existing) {
            return false;
        }

        $route = $this->routeInterface->getActiveRouteWithProject($peserta->id);

        if (!$route || !$route->kategoriProyek) {
            throw new \DomainException('Peserta tidak memiliki route aktif');
        }

        $data['id_peserta'] = $peserta->id;
        $data['projek'] = $route->kategoriProyek->nama;

        $this->presentasiInterface->create($data);

        return true;
    }
}