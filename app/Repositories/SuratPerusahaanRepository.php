<?php

namespace App\Repositories;

use App\Helpers\GenerateNomorSuratHelper;
use App\Helpers\QueryFilterHelper;
use App\Interfaces\SuratCabangInterface;
use App\Interfaces\SuratPerusahaanInterface;
use App\Models\SuratPeringatan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SuratPerusahaanRepository implements SuratPerusahaanInterface

{
    
    public function getAllSPByPerusahaan(string $idPerusahaan, array $filters, int $perPage = 14)
    {
        $query = SuratPeringatan::with('peserta.user')
            ->where('id_perusahaan', $idPerusahaan);

        $searchColumns = ['keterangan_sp', 'status_sp', 'created_at'];

        $relationSearch = [
            'peserta'      => ['sekolah'],
            'peserta.user' => ['nama'],
        ];

        $manualFilters = [
            'search' => $filters['search'] ?? null,
            'relations' => $relationSearch,
            'where' => [
                'status_sp' => $filters['status_sp'] ?? $filters['status'] ?? null,
            ],
            'date_from' => $filters['date_from'] ?? null,
            'date_to'   => $filters['date_to'] ?? null,
        ];

        $query = QueryFilterHelper::applyFilters($query, $manualFilters, $searchColumns);
        $query = QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');

        return $perPage > 0
            ? $query->paginate($filters['per_page'] ?? $perPage)
            : $query->get();
    }

    public function create(array $data): ?Model
    {
        return SuratPeringatan::create([
            'id_peserta' => $data['id_peserta'] ?? null,
            'id_perusahaan' => $data['id_perusahaan'],
            'nomor_surat' => $data['nomor_surat'],
            'keterangan_sp' => $data['keterangan_sp'] ?? null,
            'isi_sp' => $data['isi_sp'] ?? null,
            'status_sp' => $data['status_sp'] ?? null,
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
            'keterangan_sp' => $data['keterangan_sp'] ?? ($data['keterangan_surat'] ?? $sp->keterangan_sp),
            'status_sp'     => $data['status_sp'] ?? ($data['status'] ?? $sp->status_sp),
        ];

        if (isset($data['nomor_surat']) || isset($data['no_surat'])) {
            $updateData['nomor_surat'] = $data['nomor_surat'] ?? $data['no_surat'];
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
        return SuratPeringatan::with('perusahaan')->findOrFail($id);
    }

    // untuk mengambil data terakhir surat dan generate nomor surat sesuai urutan surat yang telah di buat sebelumnya
    public function getLastSPModel($idPerusahaan = null)
    {
        $query = SuratPeringatan::query();
        
        if ($idPerusahaan) {
            $query->where('id_perusahaan', $idPerusahaan);
        }
        
        return $query->latest('created_at')->first();
    }
}
