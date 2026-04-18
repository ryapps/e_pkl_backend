<?php

namespace App\Services;

use App\Helpers\Api;
use App\Interfaces\RouteInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Interfaces\PresentasiInterface;
use App\Http\Resources\PresentasiResource;
use App\Interfaces\JadwalPresentasiInterface;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\JadwalPresentasiResource;
use App\Http\Resources\DetailJadwalPresentasiResource;

class PresentasiService
{
    private JadwalPresentasiInterface $jadwalPresentasiInterface;
    private PresentasiInterface $presentasiInterface;
    private RouteInterface $routeInterface;

    public function __construct(
        PresentasiInterface $presentasiInterface,
        JadwalPresentasiInterface $jadwalPresentasiInterface,
        RouteInterface $routeInterface
    ) {
        $this->presentasiInterface = $presentasiInterface;
        $this->jadwalPresentasiInterface = $jadwalPresentasiInterface;
        $this->routeInterface = $routeInterface;
    }

    public function getPresentasi()
    {
        try {
            $data = $this->presentasiInterface->getAll();
            return Api::response($data, 'Data presentasi berhasil ditampilkan', Response::HTTP_OK);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    // For Mentor
    public function createJadwalPresentasi(array $data)
    {
        DB::beginTransaction();
        try {
            $id_mentor = auth('sanctum')->user()->mentor->id;

            $payload = [
                'id_mentor'     => $id_mentor,
                'tanggal'       => $data['tanggal'],
                'waktu_mulai'   => $data['waktu_mulai'],
                'waktu_selesai' => $data['waktu_selesai'],
                'kuota'         => $data['kuota'],
                'tipe'          => $data['tipe'],
                'link_zoom'     => $data['tipe'] === 'online' ? ($data['link_zoom'] ?? null) : null,
                'lokasi'        => $data['tipe'] === 'offline' ? ($data['lokasi'] ?? null) : null,
                'status'        => 'dijadwalkan',
            ];

            $presentasi = $this->jadwalPresentasiInterface->create($payload);

            DB::commit();
            return $presentasi;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateJadwalPresentasi(string $id, array $data)
    {
        DB::beginTransaction();
        try {
            // Mengambil Id mentor
            $data['id_mentor'] = auth()->user()->mentor->id;

            // Sesuaikan data berdasarkan tipe
            if ($data['tipe'] === 'online') {
                unset($data['lokasi']);
            } elseif ($data['tipe'] === 'offline') {
                unset($data['link_zoom']);
            }

            // Mengambil jadwal presentasi yang ada
            $jadwal = $this->jadwalPresentasiInterface->find($id);
            if (!$jadwal) {
                DB::rollBack();
                return null;
            }

            // Update jadwal presentasi
            $updated = $this->jadwalPresentasiInterface->update($id, $data);

            DB::commit();
            return $updated; 
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function catatanJadwalPresentasi(int $id, array $data)
    {
        $jadwal = $this->jadwalPresentasiInterface->find($id);

        if (!$jadwal) {
            return null; // biar controller yang handle not found
        }

        $jadwal->update($data);

        return $jadwal;
    }

    public function getDetailJadwalPresentasi($id)
    {
        try {
            $jadwal = $this->jadwalPresentasiInterface->find($id);

            if (!$jadwal) {
                return Api::response(null, 'Jadwal presentasi tidak ditemukan', Response::HTTP_NOT_FOUND);
            }

            return Api::response($jadwal, 'Detail jadwal presentasi berhasil ditampilkan', Response::HTTP_OK);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getJadwalPresentasi()
    {
        try {
            $id_mentor = auth()->user()->mentor->id;
            $data = $this->jadwalPresentasiInterface->getAll($id_mentor);

            return Api::response($data, 'Jadwal presentasi berhasil ditampilkan', Response::HTTP_OK);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getJadwalPresentasiPeserta()
    {
        try {
            $id_mentor = auth()->user()->peserta->magangTerbaru->id_mentor;
            $data = $this->jadwalPresentasiInterface->getAll($id_mentor);

            return Api::response(
                JadwalPresentasiResource::collection($data),
                'Jadwal presentasi berhasil ditampilkan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    // For Peserta
    public function applyPresentasi(array $data): bool
{
    DB::beginTransaction();
    try {
        $peserta = auth('sanctum')->user()->peserta;

        
        Log::info('Peserta Login ID', ['peserta' => optional($peserta)->id]);
        Log::info('Jadwal Apply', ['id_jadwal' => $data['id_jadwal_presentasi']]);

        // Log input request untuk debugging (opsional)
        Log::info('ApplyPresentasi Input', $data);

            // Ambil route aktif via repository
            $route = $this->routeInterface->getActiveRouteWithProject($peserta->id);

            if (!$route) {
                throw new \Exception('Peserta tidak memiliki route aktif');
            }

            $projek = optional($route->kategoriProyek)->nama ?? null;

            if (!$projek) {
                throw new \Exception('Kategori proyek tidak ditemukan');
            }

            $data['id_peserta'] = $peserta->id;
            $data['projek'] = $projek;

            $this->presentasiInterface->create($data);
        return true;

        // Pastikan jadwal presentasi ada
        $jadwal = $this->jadwalPresentasiInterface->find($data['id_jadwal_presentasi']);
        if (!$jadwal) {
            throw new \Exception('ID jadwal presentasi tidak ditemukan.');
        }

        // Cek apakah peserta sudah apply untuk jadwal ini
        $existingPresentasi = $this->presentasiInterface
            ->findByPesertaAndJadwal($peserta->id, $data['id_jadwal_presentasi']); // UUID string

        if ($existingPresentasi) {
            DB::rollBack();
            return false; // Sudah pernah apply
        }

        // Ambil route aktif via repository
        $route = $this->routeInterface->getActiveRouteWithProject($peserta->id);
        if (!$route) {
            throw new \Exception('Peserta tidak memiliki route aktif');
        }

        $projek = optional($route->kategoriProyek)->nama ?? null;
        if (!$projek) {
            throw new \Exception('Kategori proyek tidak ditemukan');
        }

        // Set data tambahan
        $data['id_peserta'] = $peserta->id;
        $data['projek'] = $projek;

        // Simpan presentasi baru
        $this->presentasiInterface->create($data);

        DB::commit();
        return true; // Berhasil apply
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Gagal Apply Presentasi: ' . $e->getMessage());
        throw $e;
    }
}

    public function getRiwayatPresentasi()
    {
        try {
            $id_peserta = auth('sanctum')->user()->peserta->id;
            $riwayat = $this->presentasiInterface->getPresentasiPeserta($id_peserta);

            return Api::response(
                PresentasiResource::collection($riwayat),
                'Riwayat presentasi berhasil ditampilkan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function filterJadwal(string $view, string $tanggal)
    {
        $idMentor = auth('sanctum')->user()->mentor->id;

        return $this->jadwalPresentasiInterface->filterByMentor($view, $tanggal, $idMentor);
    }

    public function updateRiwayat(array $data, $id)
    {
        DB::beginTransaction();
        try {
            $presentasi = $this->presentasiInterface->find($id);

            if (!$presentasi) {
                return null; // biar controller yang handle error
            }

            $this->presentasiInterface->update($id, $data);

            DB::commit();

            // kembalikan model terbaru
            return $this->presentasiInterface->find($id);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

}