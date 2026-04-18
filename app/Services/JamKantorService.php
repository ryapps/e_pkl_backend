<?php 

namespace App\Services;

use Carbon\Carbon;
use App\Helpers\Api;
use App\Models\Cabang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Interfaces\JamKantorInterface;
use App\Http\Resources\JamKantorResource;
use Symfony\Component\HttpFoundation\Response;

class JamKantorService
{
    private JamKantorInterface $jamKantorInterface;

    public function __construct(JamKantorInterface $jamKantorInterface)
    {
        $this->jamKantorInterface = $jamKantorInterface;
    }

    // Menampilkan semua jam kantor berdasarkan perusahaan
    public function getJamKantor($hari = null)
    {
        return $this->jamKantorInterface->getJamKantorToday($hari);
        
    }
    
    // Menampilkan jam kantor berdasarkan hari
    public function getJamKantorHarian($hari, $idPerusahaan)
    {
        return $this->jamKantorInterface->getJamKantorToday($hari, $idPerusahaan);
    }

    // membuat jam kantor berdasarkan hari
    public function simpanJamKantor(array $data, $hari = null)
    {
        $id_cabang = auth('sanctum')->user()->id_cabang_aktif;
        DB::beginTransaction();

        try {
            if ($hari) {
                $jamKantor = $this->jamKantorInterface->updateByHari($hari, $id_cabang, $data);
            } else {
                // Buat data baru jika tidak ada hari
                $jamKantor = $this->jamKantorInterface->create([
                    'id_cabang' => $id_cabang,
                    'hari' => $data['hari'],
                    'awal_masuk' => $data['awal_masuk'],
                    'akhir_masuk' => $data['akhir_masuk'],
                    'awal_istirahat' => $data['awal_istirahat'],
                    'akhir_istirahat' => $data['akhir_istirahat'],
                    'awal_kembali' => $data['awal_kembali'],
                    'akhir_kembali' => $data['akhir_kembali'],
                    'awal_pulang' => $data['awal_pulang'],
                    'akhir_pulang' => $data['akhir_pulang'],
                    'status' =>  $data['status'] ?? 'masuk',
                ]);
            }

            DB::commit();

            return Api::response(
                new JamKantorResource($jamKantor),
                $hari ? 'Jam Kantor Berhasil di update' : 'Jam Kantor berhasil dibuat',
                $hari ? Response::HTTP_OK : Response::HTTP_CREATED,
            );
        } catch (\Exception $e) {
            DB::rollBack();

            return Api::response(null, 'Gagal Menyimpan data Jam Kantor: ' . $e->getMessage());
        }
    }

    public function delete($hari)
    {
    $id_cabang = auth('sanctum')->user()->id_cabang_aktif;

    // Panggil repository
    return $this->jamKantorInterface->deleteByHari($hari, $id_cabang);
    }
}