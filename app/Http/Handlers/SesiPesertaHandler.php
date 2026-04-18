<?php 

namespace App\Http\Handlers;

use App\Interfaces\MagangInterface;
use App\Interfaces\SesiInterface;
use App\Interfaces\SesiPesertaInterface;
use Illuminate\Support\Facades\DB;

class SesiPesertaHandler
{
     public function __construct(
        protected SesiPesertaInterface $sesiPesertaRepo,
        protected SesiInterface $sesiRepo,
        protected MagangInterface $magangRepo
    ) {}

    public function handleAssignPeserta($idSesi, array $data)
    {
    
    $user = auth()->user();

    $inserted = [];
    $sesi = $this->sesiRepo->getById($idSesi);

    if (!$sesi) {
        throw new \Exception('Sesi tidak ditemukan');
    }

    if ($user->hasRole('perusahaan')) {

        if ($sesi->id_perusahaan !== $user->perusahaan->id) {
            throw new \Exception('Tidak memiliki akses ke sesi ini');
        }

    } elseif ($user->hasRole('cabang')) {

        if ($sesi->id_cabang !== $user->cabang->id) {
            throw new \Exception('Tidak memiliki akses ke sesi ini');
        }
    }

    $currentCount = $this->sesiPesertaRepo->countBySesi($idSesi);

    foreach ($data['peserta_id'] as $pesertaId) {

        if ($this->sesiPesertaRepo->exists($idSesi, $pesertaId)) {
            continue;
        }

        if ($currentCount >= $sesi->kuota_peserta) {
            throw new \Exception('Kuota peserta sesi sudah penuh');
        }

        $magang = $this->magangRepo->findByPesertaId($pesertaId);

        if (!$magang) {
            throw new \Exception('Peserta belum memiliki data magang');
        }

        $inserted[] = $this->sesiPesertaRepo->assign($idSesi, $pesertaId, $magang);

        $currentCount++;
    }

    return $inserted;
    }

    public function handlePindahPeserta(string $pesertaId, array $data)
    {
        $user = auth()->user();

        $toSesi = $data['to_sesi'];

        $sesi = $this->sesiRepo->getById($toSesi);

        if (!$sesi) {
           throw new \Exception('Sesi tujuan tidak ditemukan');
        }

        if ($user->hasRole('perusahaan')) {

        if ($sesi->id_perusahaan !== $user->perusahaan->id) {
            throw new \Exception('Tidak memiliki akses ke sesi ini');
        }
        } elseif ($user->hasRole('cabang')) {

        if ($sesi->id_cabang !== $user->cabang->id) {
            throw new \Exception('Tidak memiliki akses ke sesi ini');
        }
       }
        $currentCount = $this->sesiPesertaRepo->countBySesi($toSesi);

        $current = $this->sesiPesertaRepo->findByPeserta($pesertaId);

        if (!$current) {
            throw new \Exception('Peserta belum terdaftar di sesi manapun');
        }

         if ($current->sesi_id === $toSesi) {
            throw new \Exception('Peserta sudah berada di sesi tersebut');
        }

        if ($currentCount >= $sesi->kuota_peserta) {
            throw new \Exception('Kuota peserta sesi sudah penuh');
        }

        $exists = $this->sesiPesertaRepo->exists($current->sesi_id, $pesertaId);

        if (!$exists) {
            throw new \Exception(
                'Peserta tidak ada di sesi asal'
            );
        }

        $magang = $this->magangRepo->findByPesertaId($pesertaId);

        if (!$magang) {
            throw new \Exception('Peserta belum memiliki data magang');
        }

        return DB::transaction(function () use ($pesertaId, $current, $toSesi, $magang) {

        $this->sesiPesertaRepo->removePesertaFromSesi($pesertaId, $current->sesi_id);

        return $this->sesiPesertaRepo->assign($toSesi, $pesertaId, $magang);
        });
    }
}
   