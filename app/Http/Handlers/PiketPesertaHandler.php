<?php

namespace App\Http\Handlers;

use App\Models\User;
use App\Repositories\PiketPesertaRepository;
use App\Repositories\PiketRepository;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PiketPesertaHandler
{
    protected PiketPesertaRepository $piketPesertaRepo;
    protected PiketRepository $piketRepo;

    public function __construct(PiketPesertaRepository $piketPesertaRepo, PiketRepository $piketRepo)
    {
        $this->piketPesertaRepo = $piketPesertaRepo;
        $this->piketRepo = $piketRepo;
    }

    // Validate user has access to piket
    private function validateAccess(User $user, string $piketId)
    {
        $piket = $this->piketRepo->findById($piketId);
        if (!$piket) {
            throw new NotFoundHttpException("Piket tidak ditemukan");
        }
        if ($user->hasRole('perusahaan')) {
            $perusahaan = $this->ensurePerusahaanOrCabang($user);
            // Perusahaan can only access piket with null id_cabang AND matching id_perusahaan
            if ($piket->id_cabang !== null || $piket->id_perusahaan !== $perusahaan->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses ke piket ini');
            }
        } elseif ($user->hasRole('cabang')) {
            $cabang = $user->cabang;
            // Cabang can only access piket with matching id_cabang
            if (!$cabang || $piket->id_cabang !== $cabang->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses ke piket ini');
            }
        } else {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }
    }

    // Helper method to ensure user is perusahaan or cabang
    private function ensurePerusahaanOrCabang(User $user)
    {
        if ($user->perusahaan) {
            return $user->perusahaan;
        }
        if ($user->cabang) {
            return $user->cabang->perusahaan;
        }
        throw new HttpException(403, 'User bukan perusahaan atau cabang');
    }

    // Tambah peserta ke piket
    public function attachPeserta(User $user, string $piketId, array $pesertaIds)
    {
        // Validate access first
        $this->validateAccess($user, $piketId);
        foreach ($pesertaIds as $id) {
            if ($this->piketPesertaRepo->exists($piketId, $id)) {
                throw new \InvalidArgumentException("Peserta dengan ID $id sudah terdaftar di piket");
            }
        }
        return $this->piketPesertaRepo->attachPeserta($piketId, $pesertaIds);
    }

    // Hapus peserta dari piket
    public function detachPeserta(User $user, string $piketId, array $pesertaIds)
    {
        // Validate access first
        $this->validateAccess($user, $piketId);
        foreach ($pesertaIds as $id) {
            if (!$this->piketPesertaRepo->exists($piketId, $id)) {
                throw new \InvalidArgumentException("Peserta dengan ID $id tidak terdaftar di piket");
            }
        }
        return $this->piketPesertaRepo->detachPeserta($piketId, $pesertaIds);
    }
}
