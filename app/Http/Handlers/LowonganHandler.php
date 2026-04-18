<?php

namespace App\Http\Handlers;

use App\Interfaces\CabangInterface;
use App\Interfaces\LowonganInterface;
use App\Services\MagangService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class LowonganHandler
{
    private LowonganInterface $lowonganInterface;
    private MagangService $magangService;

    private CabangInterface $cabangInterface;

    public function __construct(LowonganInterface $lowonganInterface, MagangService $magangService, CabangInterface $cabangInterface)
    {
        $this->lowonganInterface = $lowonganInterface;
        $this->magangService = $magangService;
        $this->cabangInterface = $cabangInterface;
    }

    public function handleDaftarLowongan($filters, $perPage)
    {
    $user = auth()->user();

    if (!$user) {
        throw new \Exception('User tidak login', 401);
    }

    $role = $user->getRoleNames()->first();

    if ($role === 'perusahaan') {

        if (!$user->perusahaan) {
            throw new \Exception('User bukan perusahaan', 403);
        }

        $perusahaanId = $user->perusahaan->id;

        $lowongan = $this->lowonganInterface->getByPerusahaan($perusahaanId, $filters, $perPage);

    } elseif ($role === 'cabang') {

        if (!$user->cabang) {
            throw new \Exception('User bukan cabang', 403);
        }

        $cabangId = $user->cabang->id;

        $lowongan = $this->lowonganInterface->getByCabang($cabangId, $filters, $perPage);

    } else {
        throw new \Exception('Role tidak diizinkan', 403);
    }

    $lowongan->getCollection()->transform(function ($item) {
        $item->totalPeserta = $this->magangService->countPendaftar($item->id);
        return $item;
    });

    return $lowongan;
   }

    public function getAllLowongan(array $filters)
    {
    $perPage = $filters['per_page'] ?? 10;

    $lowongan = $this->lowonganInterface->getWithFilters($filters, $perPage);

    $lowongan->getCollection()->transform(function ($item) {
        $item->totalPeserta = $this->magangService->countPendaftar($item->id);
        return $item;
    });

    return $lowongan;
    }


    public function getLowonganById($id)
    {
        $cacheKey = 'lowongan_' . $id;

        $data = Cache::remember($cacheKey, 3600, function () use ($id) {
            $data = $this->lowonganInterface->find($id);

            if (!$data) {
                return null;
            }

            $data->totalPeserta = $this->magangService->countPendaftar($id);

            return $data;
        });
        if (!$data) {
            throw new \Exception('Lowongan tidak ditemukan');
        }

        return $data;
    }

   public function simpanLowongan(mixed $id = null, array $data)
{
    $user = auth()->user();

    if (!$user) {
        throw new \Exception('User tidak login', 401);
    }

    $role = $user->getRoleNames()->first();

    if (!$role) {
        throw new \Exception('User tidak punya role', 403);
    }

    if ($id) {
        $lowongan = $this->lowonganInterface->find($id);

        if (!$lowongan) {
            throw new \Exception('Lowongan tidak ditemukan', 404);
        }

       return  $updated = $this->lowonganInterface->update($id, $data);

    }

    if (!isset($data['id_divisi'])) {
        throw new \Exception('id_divisi wajib ada', 400);
    }

    if ($role === 'perusahaan') {

        $perusahaan = $user->perusahaan;

        if (!$perusahaan) {
         throw new \Exception('User tidak punya perusahaan', 403);
        }

        if (empty($data['id_cabang'])) {

            $payload = [
                'id_perusahaan' => $perusahaan->id,
                'id_cabang' => null,
                'id_divisi' => $data['id_divisi'],
                'nama' => $data['nama'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'max_kuota' => $data['max_kuota'],
                'requirement' => $data['requirement'],
                'jobdesc' => $data['jobdesc'],
                'status' => true,
                'status_magang' => $data['status_magang']
            ];

            return $this->lowonganInterface->create($payload);
        }

        else {

            $cabang = $this->cabangInterface->find($data['id_cabang'], $perusahaan->id);

            if (!$cabang) {
                throw new \Exception('Cabang tidak valid untuk perusahaan ini', 403);
            }

            if (!$cabang->divisi()->where('id', $data['id_divisi'])->exists()) {
                throw new \Exception('Divisi tidak ada di cabang tersebut', 403);
            }

            $payload = [
                'id_perusahaan' => $perusahaan->id,
                'id_cabang' => $data['id_cabang'],
                'id_divisi' => $data['id_divisi'],
                'nama' => $data['nama'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'max_kuota' => $data['max_kuota'],
                'requirement' => $data['requirement'],
                'jobdesc' => $data['jobdesc'],
                'status' => true,
                'status_magang' => $data['status_magang']
            ];

            return $this->lowonganInterface->create($payload);
        }
    }

    elseif ($role === 'cabang') {

        $cabang = $user->cabang;

        if (!$cabang) {
            throw new \Exception( 'User cabang tidak valid', 403);
        }

        if (!$cabang->divisi()->where('id', $data['id_divisi'])->exists()) {
            throw new \Exception('Divisi tidak ada di cabang ini', 403);
        }

        $payload = [
            'id_perusahaan' => $cabang->id_perusahaan,
            'id_cabang' => $cabang->id,
            'id_divisi' => $data['id_divisi'],
            'nama' => $data['nama'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'max_kuota' => $data['max_kuota'],
            'requirement' => $data['requirement'],
            'jobdesc' => $data['jobdesc'],
            'status' => true,
            'status_magang' => $data['status_magang']
        ];

       return $this->lowonganInterface->create($payload);
    }
     throw new \Exception('Role tidak diizinkan', 403);
}

    public function tutupLowongan($id)
    {
        $lowongan = $this->lowonganInterface->find($id);
    
        if (!$lowongan) {
            throw new \Exception(
                'Lowongan tidak ditemukan',
                Response::HTTP_NOT_FOUND
            );
        }
    
        DB::beginTransaction();
    
        try {
            $data = ['status' => false];
    
            $updatedLowongan = $this->lowonganInterface->update($id, $data);
            Cache::forget('lowongan_'. $id);
            DB::commit();
    
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}