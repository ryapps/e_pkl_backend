<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\AttendanceInterface;
use App\Models\Izin;

class AttendanceRepository extends BaseRepository implements AttendanceInterface
{
    public function __construct(Izin $model)
    {
        $this->model = $model;
    }

    public function getAllAttendance(array $filters = [], int $perPage = 10, $idCabang = null)
    {
        $query = $this->model->newQuery();

        // ✅ FILTER CABANG
        if ($idCabang) {
            $query->where('id_cabang', $idCabang);
        }

        // ✅ WAJIB EAGER LOAD SEMUA RELASI YANG DIPAKAI DI RESOURCE
        $query->with([
            'foto',                 // ✅ untuk: $this->foto
            'peserta.sekolah',
            'peserta.user.foto',    // ✅ kalau foto juga ada di user
        ]);

        // mengambil request search lalu unset agar di query filter helper nya tidak terpanggil
        $searchTerm = $filters['search'] ?? '';
        unset($filters['search']);

        // untuk fitur search biasa dan search relasi
        $this->searchByRelation($query, $searchTerm);

        QueryFilterHelper::applyFilters($query, $filters);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    public function searchByRelation($query, $search)
    {
        // definisikan relasi dan kolom yang akan di search
        $relations = [
            'peserta' => ['sekolah'],
            'peserta.user' => ['name'],
        ];

        // jika search kosong, kembalikan query tanpa modifikasi
        if (empty($search)) {
            return $query;
        }

        $query->where(function ($q) use ($search, $relations) {
                // mencari berdasarkan relasi user dan peserta
                foreach ($relations as $relation => $columns) {
                    $q->orWhereRelation($relation, function ($r) use ($columns, $search) {
                        $r->whereAny($columns, 'like', "%{$search}%");
                    });
                }
            });
    }
}
