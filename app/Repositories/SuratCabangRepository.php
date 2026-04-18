<?php

namespace App\Repositories;

use App\Helpers\GenerateNomorSuratHelper;
use App\Helpers\QueryFilterHelper;
use App\Interfaces\SuratCabangInterface;
use App\Models\SuratPeringatan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SuratCabangRepository implements SuratCabangInterface
{
    public function getAllSPByCabang(string $idCabang, array $filters, int $perPage = 14)
    {
        $query = SuratPeringatan::with('peserta.user')
            ->where('id_cabang', $idCabang);

        $searchColumns = ['keterangan_sp', 'status_sp', 'created_at'];

        $relationSearch = [
            'peserta'      => ['sekolah'],
            'peserta.user' => ['nama'],
        ];

        $manualFilters = [
            'search'      => $filters['search'] ?? null,
            'relations'   => $relationSearch,
            'where'       => [
                'status_sp' => $filters['status_sp'] ?? null,
            ],
            'date_from'   => $filters['date_from'] ?? null,
            'date_to'     => $filters['date_to'] ?? null,
        ];

        $query = QueryFilterHelper::applyFilters($query, $manualFilters, $searchColumns);
        $query = QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');


        return $perPage > 0
            ? $query->paginate($filters['per_page'] ?? $perPage)
            : $query->get();
    }



    /**
     * Create Surat Peringatan Cabang
     * Repository = Database queries only
     */
    public function create(array $data): ?Model
    {
        return SuratPeringatan::create([
            'id_peserta' => $data['id_peserta'],
            'id_cabang' => $data['id_cabang'],
            'nomor_surat' => $data['nomor_surat'],
            'keterangan_sp' => $data['keterangan_sp'],
            'isi_sp' => $data['isi_sp'],
            'status_sp' => $data['status_sp'],
        ]);
    }

    public function find(mixed $id): ?Model
    {
        return SuratPeringatan::findOrFail($id);
    }


    public function update(mixed $id, array $data): Model
    {

        $sp = SuratPeringatan::findOrFail($id);

        $updateData = [
            'isi_sp'        => $data['isi_sp'] ?? $sp->isi_sp,
            'keterangan_sp' => $data['keterangan_sp'] ?? $sp->keterangan_sp,
            'status_sp'     => $data['status_sp'] ?? $sp->status_sp
        ];

        // nomor_surat bisa diupdate jika dikirim
        if (isset($data['nomor_surat'])) {
            $updateData['nomor_surat'] = $data['nomor_surat'];
        }

        $sp->update($updateData);

        return $sp;
    }

    public function delete(mixed $id): Model
    {
        $sp = SuratPeringatan::findOrFail($id);
        $sp->delete();
        return $sp;
    }

    public function detailDataSP(string $id)
    {
        return SuratPeringatan::with('cabang.perusahaan')->findOrFail($id);
    }

    // untuk mengambil data terakhir surat dan generate nomor surat sesuai urutan surat yang telah di buat sebelumnya
    public function getLastSPModel($idCabang = null, $year = null)
    {
        $query = SuratPeringatan::query();
        
        if ($idCabang) {
            $query->where('id_cabang', $idCabang);
        }
        
        if ($year) {
            $query->whereYear('created_at', $year);
        }
        
        return $query->latest('created_at')->first();
    }
}