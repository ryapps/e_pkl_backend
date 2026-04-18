<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\LowonganInterface;
use App\Models\Lowongan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class LowonganRepository implements LowonganInterface
{
    public function __construct(
        protected Lowongan $lowongan
    ){}
    
    public function getAll(): Collection
    {
        return $this->lowongan->all();
    }

    // public function getByPerusahaan(string $perusahaanId)
    // {

    //     return $this->lowongan->with(['divisi', 'cabang'])
    //         ->where('id_perusahaan', $perusahaanId)
    //         // ->whereNull('id_cabang') 
    //         ->latest()
    //         ->get();
    // }
    public function getByPerusahaan(string $perusahaanId, $filters, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->lowongan->with([
            'perusahaan',
            'divisi',
            'cabang'
        ])->where('id_perusahaan', $perusahaanId)->whereNull('id_cabang');

        $searchColumn = [
            'nama'
        ];
        if (isset($filters['status_magang']) && $filters['status_magang'] !== '') {
            $filters['whereIn'] = [
                'status_magang' => (array) $filters['status_magang']
            ];
        }
        $query = QueryFilterHelper::applyFilters($query, $filters, $searchColumn); //  untuk filter berdasarkan search nama
        $query = QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc'); // untuk sorting

        return $query->paginate($perPage);
    }

    // public function getByCabang(string $cabangId)
    // {

    //     return $this->lowongan->with(['divisi', 'cabang'])
    //         ->where('id_cabang', $cabangId)
    //         ->latest()
    //         ->get();
    // }
    public function getByCabang(string $cabangId, $filters, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->lowongan->with([
            'perusahaan',
            'divisi',
            'cabang'
        ])->where('id_cabang', $cabangId);

        if (isset($filters['status_magang']) && $filters['status_magang'] !== '') {
            $filters['whereIn'] = [
                'status_magang' => (array) $filters['status_magang']
            ];
        }
        $searchColumn = [
            'nama'
        ];
        $query = QueryFilterHelper::applyFilters($query, $filters, $searchColumn); //  untuk filter berdasarkan search nama
        $query = QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc'); // untuk sorting

        return $query->paginate($perPage);
    }

    public function find(mixed $id): ?Lowongan
    {
        return $this->lowongan->find($id);
    }

    public function create(array $data): ?Lowongan
    {
         return DB::transaction(function () use ($data) {

            $lowongan = $this->lowongan->create($data);

            if (isset($data['id_perusahaan'])) {
                Cache::forget('lowongan_perusahaan_'.$data['id_perusahaan']);
            }

            return $lowongan;
        });
    }

    public function update(mixed $id, array $data): Lowongan
    {
        return DB::transaction(function () use ($id, $data) {

            $lowongan = $this->lowongan->findOrFail($id);
            $lowongan->update($data);

            Cache::forget('lowongan_'.$id);

            if ($lowongan->id_perusahaan) {
                Cache::forget('lowongan_perusahaan_'.$lowongan->id_perusahaan);
            }

            return $lowongan;
        });
    }


    public function delete(mixed $id): Lowongan
    {
        $data = $this->lowongan->findOrFail($id);
        $data->delete();
        return $data;
    }

    public function getWithFilters($filters, int $perPage = 10)
    {
        $searchColumn = [
            'jobdesc',
            'requirement',
        ];

        $query = $this->lowongan->with([
            'perusahaan',
            'divisi',
            'cabang'
        ]);

        $query = QueryFilterHelper::applyFilters($query, $filters, $searchColumn); //  untuk filter berdasarkan search nama
        $query = QueryFilterHelper::applySorting($query, $filters); // untuk sorting

        return $query->paginate($perPage);
    }
}
