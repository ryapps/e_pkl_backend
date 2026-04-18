<?php

namespace App\Http\Handlers;

use App\Models\SuratPenerimaan;
use App\Repositories\SuratPenerimaanRepository;
use Illuminate\Support\Facades\DB;

class SuratPenerimaanHandler
{
    protected SuratPenerimaanRepository $repository;

    public function __construct(SuratPenerimaanRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Create Surat Penerimaan dengan auto mapping
     * id_perusahaan & id_cabang berdasarkan role user.
     *
     * @param  mixed  $user
     * @param  array  $data
     * @return mixed
     */

    public function createWithIdCabangIdPerusahaan($user, array $data)
    {

            // role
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

            //nomor surat
            $nomorSurat = $this->generateNomerSurat(
                $data['pendidikan'],
                $data['jurusan']
            );


            $payload = array_merge($data, [
                'id_perusahaan' => $idPerusahaan,
                'id_cabang'     => $idCabang,
                'nomer_surat'   => $nomorSurat,
            ]);


            return $this->repository->store($payload);
    }
    

    

    //generate
    private function generateNomerSurat(string $pendidikan, string $jurusan): string
    {
        $year = now()->year;

        $count = SuratPenerimaan::whereYear('created_at', $year)
        ->where('pendidikan', $pendidikan)
            ->where('jurusan', $jurusan)
            ->lockForUpdate()
            ->count() + 1;

        return sprintf(
            '%03d/%s/%s%d',
            $count,
            strtoupper($pendidikan),
            strtoupper($jurusan),
            $year
        );
    }
    
}
