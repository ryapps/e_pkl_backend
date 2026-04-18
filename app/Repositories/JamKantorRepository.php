<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Cabang;
use App\Models\JamKantor;
use Illuminate\Support\Str;
use App\Enums\JamKantorStatus;
use Illuminate\Support\Facades\Log;
use App\Interfaces\JamKantorInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class JamKantorRepository implements JamKantorInterface
{
    public function __construct(
        protected JamKantor $model
    ){}

    public function getAll($idPerusahaan, $idCabang = null): Collection
    {
    $query = $this->model->with('sesi')
        ->whereHas('sesi', function ($q) use ($idPerusahaan, $idCabang) {

            $q->where('id_perusahaan', $idPerusahaan);

            if ($idCabang) {
                $q->where('id_cabang', $idCabang);
            } else {
                $q->whereNull('id_cabang');
            }

        });

    return $query->get();
    }

        public function getJamKantorToday($idCabang)
        {
            $hari = Carbon::now('Asia/Jakarta')
                ->locale('id')
                ->isoFormat('dddd');

            Log::info('DEBUG JAM KANTOR', [
                'id_cabang' => $idCabang,
                'hari' => $hari,
            ]);

            return $this->model->where('id_cabang', $idCabang)
                ->where('hari', $hari)
                ->first();
        }

    public function create(array $data): JamKantor
    {
        $data['id'] = Str::uuid();
        return $this->model->create($data);
    }

    // Create jam kantor cabang berdasarkan id cabang yang dimiliki user
    public function createForCabang(mixed $data): JamKantor
    {
        // Default status menggunakan enum 
        $data['status'] = $data['status'] ?? JamKantorStatus::MASUK->value;

        return $this->model->create($data);
    }

    public function simpanJamKantor(array $data): JamKantor
    {
        return $this->model->create($data);
    }

    public function updateByHari(array $data, $hari, $idCabang): JamKantor
    {
        $jamKantor = $this->model->where('hari', $hari)
            ->where('id_cabang', $idCabang)
            ->first();

        if (!$jamKantor) {
            throw new \Exception("Jam kantor untuk hari {$hari} tidak ditemukan.");
        }

        $jamKantor->update($data);

        return $jamKantor;
    }

    public function findByCabangAndHari(string $idCabang, string $hari): ?JamKantor
    {
        return $this->model->where('id_cabang', $idCabang)->where('hari', $hari)->first();
    }

    public function findById(string $id): ?JamKantor
    {
        return $this->model->find($id);
    }

    public function deleteByHari(string $hari)
    {
        $jam = $this->model->where('hari', $hari)
            ->first();

        if (!$jam) {
            return false;
        }

        $deletedData = $jam->replicate();

        $jam->delete();

        return $deletedData;
    }

    public function isCabangBelongsToPerusahaan(string $idCabang, string $idPerusahaan): bool
    {
        return Cabang::where('id', $idCabang)->where('id_perusahaan', $idPerusahaan)->exists();
    }



    public function find($hari): ?JamKantor
    {
        return $this->model->where('hari', $hari)->first();
    }

    public function update($id, $data): JamKantor
    {
        $jam = $this->model->findOrFail($id);
        $jam->update($data);
        return $jam;
    }

    public function delete(mixed $id): Model
    {
        $jam = $this->model->findOrFail($id);

        $deletedData = $jam->replicate();

        $jam->delete();

        return $deletedData;
    }
    public function findByDay(string $hari)
    {
        return $this->model->where('hari', $hari)->get();
    }

    public function updateStatus(string $hari, string $status)
    {
        $jamKantor = $this->model->where('hari', $hari)->first();

        if (! $jamKantor) {
            return null;
        }

        $jamKantor->status = $status;
        $jamKantor->save();

        return $jamKantor;
    }

    public function getByCabang(int $idCabang): Collection
    {
        return $this->model->where('id_cabang', $idCabang)
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat')")
            ->get();
    }

    public function updateOrCreateJamKantor($idSesi, array $jam)
    {
        $hari = strtolower($jam['hari']);

        return $this->model->updateOrCreate(
        [
            'id_sesi' => $idSesi,
            'hari' => strtolower($jam['hari'])
        ],
        [
            'status' => $jam['status'],
            'masuk' => $jam['masuk'] ?? null,
            'istirahat' => $jam['istirahat'] ?? null,
            'kembali' => $jam['kembali'] ?? null,
            'pulang' => $jam['pulang'] ?? null,
        ]
        );
    } 
}