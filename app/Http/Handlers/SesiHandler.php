<?php 

namespace App\Http\Handlers;

use App\Interfaces\SesiInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class SesiHandler
{
    public function __construct(
        protected SesiInterface $sesiRepo
    ) {}

    public function handleGetAll()
    {
    $user = auth()->user();

    if (!$user) {
        throw new \Exception('User tidak terautentikasi');
    }

    if ($user->hasRole('perusahaan')) {

        if (!$user->perusahaan) {
            throw new \Exception('User perusahaan tidak terhubung dengan perusahaan');
        }

        return $this->sesiRepo->getByPerusahaan($user->perusahaan->id);

    }

    if ($user->hasRole('cabang')) {

        if (!$user->cabang) {
            throw new \Exception('User cabang tidak terhubung dengan cabang');
        }

        return $this->sesiRepo->getByCabang($user->cabang->id);

    }

    throw new \Exception('Role tidak diizinkan');
    }

    public function handleStore(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = auth()->user();

            if (!$user) {
                throw new \Exception('Usert tidak terautentikasi');
            }

            $data['id'] = Str::uuid();

            $data['kuota_peserta'] = $data['kuota_peserta'] ?? 0;

            if ($user->hasRole('perusahaan')) {

            $data['id_perusahaan'] = $user->perusahaan->id;
            $data['id_cabang'] = null;

        } elseif ($user->hasRole('cabang')) {

            $data['id_perusahaan'] = $user->cabang->id_perusahaan;
            $data['id_cabang'] = $user->cabang->id;

        } else {
            throw new \Exception('Role tidak diizinkan');
        }

            return $this->sesiRepo->create($data);
        });
    }

    public function handleUpdate(string $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $sesi = $this->sesiRepo->getById($id);

            if (!$sesi) {
                throw new Exception('Sesi tidak ditemukan');
            }

            return $this->sesiRepo->update($id, $data);
        });
    }

    public function handleDelete(string $id)
    {
        return DB::transaction(function () use ($id) {

            $sesi = $this->sesiRepo->getById($id);

            if (!$sesi) {
                throw new Exception('Sesi tidak ditemukan');
            }

            if ($sesi->peserta()->exists()) {
                throw new Exception(
                    'Sesi tidak dapat dihapus karena masih memiliki peserta'
                );
            }

            return $this->sesiRepo->delete($id);
        });
    }

}