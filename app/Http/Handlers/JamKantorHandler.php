<?php

namespace App\Http\Handlers;

use App\Helpers\Api;
use app\Models\Jam_Kantor;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Interfaces\JamKantorInterface;
use App\Http\Resources\JamKantorResource;
use App\Repositories\JamKantorRepository;

class JamKantorHandler
{
    protected $jamKantorInterface;
    protected $repo;

    public function __construct(JamKantorInterface $jamKantorInterface, JamKantorRepository $repo)
    {
        $this->jamKantorInterface = $jamKantorInterface;
        $this->repo = $repo;
    }

    /**
     * Create Jam kanntor dengan auto mapping
     * id_perusahaan & id_cabang berdasarkan role user.
     *
     * @param  mixed  $user
     * @param  array  $data
     * @return mixed
     */

    public function handleGetAll()
    {
    $user = auth()->user();

    if ($user->hasRole('perusahaan')) {

        if (!$user->perusahaan) {
            throw new \Exception('User perusahaan belum terhubung dengan perusahaan');
        }

        $idPerusahaan = $user->perusahaan->id;
        $idCabang = null;

    } elseif ($user->hasRole('cabang')) {

        if (!$user->cabang) {
            throw new \Exception('User cabang belum terhubung dengan cabang');
        }

        $idPerusahaan = $user->cabang->id_perusahaan;
        $idCabang = $user->cabang->id;

    } else {
        throw new \Exception('Role tidak diizinkan');
    }

    return $this->repo->getAll($idPerusahaan, $idCabang);
    }

    public function simpanJamKantor($user,array $data, $hari = null)
    {
            if ($user->hasRole('perusahaan')) {
                if (!$user->perusahaan) {
                    throw new \Exception(
                        'User perusahaan belum terhubung dengan perusahaan'
                    );
                }
                $idPerusahaan = $user->perusahaan->id;
                $idCabang     = null;

            } elseif ($user->hasRole('cabang')) {
                if (!$user->cabang) {
                    throw new \Exception(
                        'User cabang belum terhubung dengan cabang'
                    );
                }
                $idPerusahaan = $user->cabang->id_perusahaan;
                $idCabang     = $user->cabang->id;

        } else {
            throw new \Exception('Role tidak diizinkan');
        }

        $data = array_merge($data, [
                'id_perusahaan' => $idPerusahaan,
                'id_cabang'     => $idCabang,
            ]);

        DB::beginTransaction();

        try {
            if ($hari) {
                // UPDATE
                $jamKantor = $this->jamKantorInterface->updateByHari($idCabang, $hari, $data);
            } else {
                // CREATE
                $jamKantor = $this->jamKantorInterface->createForCabang($data);
            }

            DB::commit();
            return $jamKantor;

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateJamKantor($idCabang, array $data, $hari)
    {
        return $this->jamKantorInterface->updateByHari( $idCabang, $hari, $data);
    }
    public function getJamKantorHarian($hari)
    {
        return $this->jamKantorInterface->getJamKantorToday($hari);
    }
    public function delete(string $hari)
    {
        $id_cabang = auth()->user()->id_cabang_aktif;

        return $this->jamKantorInterface->deleteByHari($hari, $id_cabang);
    }

    public function updateStatusJamKantor(string $hari, bool $aktif)
    {
        $status = $aktif ? 'masuk' : 'libur';

        return $this->jamKantorInterface->updateStatus($hari, $status);
    }
    
     public function getJamKantor($idCabang)
    {
        $keyCache = 'jam_kantor_cabang_'. $idCabang;

        return Cache::remember($keyCache, 3600, function () use ($idCabang) {
            return $this->jamKantorInterface->getAll()->where('id_cabang', $idCabang);
        });
    }

    public function bulkSave(array $data)
    {
    $user = auth()->user();

    if ($user->hasRole('perusahaan')) {

        if (!$user->perusahaan) {
            throw new \Exception('User perusahaan belum terhubung dengan perusahaan');
        }

        $idPerusahaan = $user->perusahaan->id;
        $idCabang = null;

    } elseif ($user->hasRole('cabang')) {

        if (!$user->cabang) {
            throw new \Exception('User cabang belum terhubung dengan cabang');
        }

        $idPerusahaan = $user->cabang->id_perusahaan;
        $idCabang = $user->cabang->id;

    } else {
        throw new \Exception('Role tidak diizinkan');
    }

    $results = [];

    foreach ($data['jam_kantor'] as $hariData) {

        $hari = $hariData['hari'];

        foreach ($hariData['sesi'] ?? [] as $sesi) {

            $sesiModel = $this->sesiRepo->getById($sesi['id_sesi']);

            if (!$sesiModel) {
                throw new \Exception('Sesi tidak ditemukan');
            }

            if ($sesiModel->id_perusahaan !== $idPerusahaan) {
                throw new \Exception('Sesi bukan milik perusahaan ini');
            }

            if ($idCabang && $sesiModel->id_cabang !== $idCabang) {
                throw new \Exception('Sesi bukan milik cabang ini');
            }

            $results[] = $this->repo->updateOrCreateJamKantor(
                $sesi['id_sesi'],
                [
                    'hari' => $hari,
                    'masuk' => $sesi['masuk'],
                    'pulang' => $sesi['pulang'],
                    'status' => $sesi['status'] ?? true,
                ]
            );
        }
    }

    return collect($results);
    }  
}