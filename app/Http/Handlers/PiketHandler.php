<?php

namespace App\Http\Handlers;

use App\Models\User;
use App\Repositories\PiketPesertaRepository;
use App\Repositories\PiketRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PiketHandler
{
    protected PiketRepository $piketRepo;
    protected PiketPesertaRepository $piketPesertaRepo;
    public function __construct(PiketRepository $piketRepo, PiketPesertaRepository $piketPesertaRepo)
    {
        $this->piketRepo = $piketRepo;
        $this->piketPesertaRepo = $piketPesertaRepo;
    }
    // Validasi bahwa user adalah perusahaan atau cabang perusahaan.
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

    // Get all piket based on user role
    public function getAll(User $user, array $filters = [], $shift = null)
    {
        // Check if user has 'perusahaan' role
        if ($user->hasRole('perusahaan')) {
            $perusahaan = $this->ensurePerusahaanOrCabang($user);
            // Get piket without id_cabang (null) - perusahaan level piket
            return $this->piketRepo->getPiketByPerusahaan($perusahaan->id, $filters, $shift);
        }
        // Check if user has 'cabang' role
        elseif ($user->hasRole('cabang')) {
            $cabang = $user->cabang;
            if (!$cabang) {
                throw new HttpException(403, 'User cabang tidak valid');
            }
            // Get piket by cabang - cabang level piket
            return $this->piketRepo->getPiketByCabang($cabang->id, $filters, $shift);
        } elseif ($user->hasRole('peserta')) {
            $peserta = $user->peserta;
            if (!$peserta) {
                throw new HttpException(403, 'User peserta tidak valid');
            }
            if ($peserta->id_cabang === null) {
                return $this->piketRepo->getPiketByPerusahaan($peserta->id_perusahaan, $filters, $shift);
            }
            // Get piket by peserta - peserta level piket
            return $this->piketRepo->getPiketByCabang($peserta->id_cabang, $filters, $shift);
        } else {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }
    }

    // Ambil piket by ID dan load relasi peserta + cabang
    public function getById(User $user, string $id)
    {
        $piket = $this->piketRepo->findById($id);
        if (!$piket) {
            throw new NotFoundHttpException("Piket tidak ditemukan");
        }
        // Validate access based on role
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
        } elseif ($user->hasRole('peserta')) {
            $peserta = $user->peserta;
            // Peserta can only access piket with matching id_peserta
            if (!$peserta || $piket->id_cabang !== $peserta->id_cabang) {
                throw new HttpException(403, 'Anda tidak memiliki akses ke piket ini');
            }
        } else {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }
        // Load user peserta dan data cabang
        $piket->load('peserta.user', 'cabang');
        return $piket;
    }

    // Buat piket baru dan validasi cabang + peserta sebelum create
    public function create(User $user, array $data)
    {
        // Validate user has appropriate role
        if (!$user->hasRole('perusahaan') && !$user->hasRole('cabang')) {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }
        return $this->piketRepo->create($user, $data);
    }

    // Update piket + validasi cabang dan peserta sebelum update
    public function update(User $user, string $id, array $data)
    {
        // Pastikan piket exist
        $piket = $this->piketRepo->findById($id);
        if (!$piket) {
            throw new NotFoundHttpException("Piket tidak ditemukan");
        }
        // Validate access based on role
        if ($user->hasRole('perusahaan')) {
            $perusahaan = $this->ensurePerusahaanOrCabang($user);
            // Perusahaan can only update piket with null id_cabang AND matching id_perusahaan
            if ($piket->id_cabang !== null || $piket->id_perusahaan !== $perusahaan->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses untuk mengupdate piket ini');
            }
            // Perusahaan role CANNOT specify id_cabang in update
            if (!empty($data['id_cabang'])) {
                throw new HttpException(403, 'User perusahaan tidak dapat mengubah piket ke cabang spesifik');
            }
        } elseif ($user->hasRole('cabang')) {
            $cabang = $user->cabang;
            // Cabang can only update piket with matching id_cabang
            if (!$cabang || $piket->id_cabang !== $cabang->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses untuk mengupdate piket ini');
            }
            // Cabang cannot change id_cabang to another cabang
            if (!empty($data['id_cabang']) && $data['id_cabang'] !== $cabang->id) {
                throw new HttpException(403, 'Anda hanya dapat mengupdate piket untuk cabang Anda sendiri');
            }
        } else {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }
        // Validasi peserta jika dikirim
        if (isset($data['peserta'])) {
            foreach ($data['peserta'] as $pesertaId) {
                if (!$this->piketPesertaRepo->pesertaExists($pesertaId)) {
                    throw new NotFoundHttpException("Peserta dengan ID $pesertaId tidak ditemukan");
                }
            }
        }
        return $this->piketRepo->update($id, $data);
    }

    // Hapus piket setelah validasi keberadaan
    public function delete(User $user, string $id)
    {
        $piket = $this->piketRepo->findById($id);
        if (!$piket) {
            throw new NotFoundHttpException("Piket tidak ditemukan");
        }
        // Validate access based on role
        if ($user->hasRole('perusahaan')) {
            $perusahaan = $this->ensurePerusahaanOrCabang($user);
            // Perusahaan can only delete piket with null id_cabang AND matching id_perusahaan
            if ($piket->id_cabang !== null || $piket->id_perusahaan !== $perusahaan->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses untuk menghapus piket ini');
            }
        } elseif ($user->hasRole('cabang')) {
            $cabang = $user->cabang;
            // Cabang can only delete piket with matching id_cabang
            if (!$cabang || $piket->id_cabang !== $cabang->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses untuk menghapus piket ini');
            }
        } else {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }
        return $this->piketRepo->delete($id);
    }
}
