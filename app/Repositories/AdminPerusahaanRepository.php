<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\AdminPerusahaanInterface;
use App\Models\AdminPerusahaan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class AdminPerusahaanRepository implements AdminPerusahaanInterface
{
    public function getAll(): Collection
    {
        // $query = AdminPerusahaan::query();

        // return $query->when($id, function ($q) use ($id) {
        //     $q->where('id_cabang', $id);
        // })->get();
        // return AdminPerusahaan::where('id_cabang', $id)->get();

        // mengembalikan semua data admin perusahaan yang ada
        return AdminPerusahaan::all();
    }

    public function getByPerusahaan($id_cabang)
    {
        // melakukan query untuk mencari admin perusahaan berdasarkan id perusahaan
        $query = AdminPerusahaan::query();

        return $query->when($id_cabang, function ($q) use ($id_cabang) {
            $q->where('id_perusahaan', $id_cabang);
        });
        // return Admin_cabang::where('id_cabang', $id_cabang)->get();
    }

    public function getAllAdminPerusahaan(array $filters = [], int $perPage = 10)
    {
        // membuat query dengan relasi divisi dan user
        $query = AdminPerusahaan::with(['user']);

        // kolom apa saja yang akan di search
        // $searchColumns = ['deskripsi'];
        // $relations = [
        //     'user' => ['nama', 'email', 'telepon']
        // ];

        // mengambil request search lalu unset agar di query filter helper nya tidak terpanggil
        $searchTerm = $filters['search'] ?? '';
        unset($filters['search']);

        // untuk fitur search biasa dan search relasi
        $this->handleSearch($query, $searchTerm);

        // menerapkan filter dan sorting menggunakan helper
        QueryFilterHelper::applyFilters($query, $filters);
        QueryFilterHelper::applySorting($query, $filters);

        // mengembalikan data dengan pagination
        return $query->paginate($perPage);
    }



    public function find($id): ?AdminPerusahaan
    {
        // mengambil data admin perusahaan berdasarkan id
        return AdminPerusahaan::findOrFail($id);
    }

    public function findByUser($id): ?AdminPerusahaan
    {
        // melakukan query untuk mencari admin perusahaan berdasarkan id user
        $query = AdminPerusahaan::query();

        return $query->when($id, function ($q) use ($id) {
            $q->where('id_cabang', $id);
        });
        // return AdminCabang::where('id_cabang', $id)->first();
    }

    public function create(array $data): ?AdminPerusahaan
    {
        // membuat data admin perusahaan baru
        return AdminPerusahaan::create($data);
    }

    public function update($id, array $data): AdminPerusahaan
    {
        // mencari data admin perusahaan berdasarkan id
        $admin_perusahaan = AdminPerusahaan::findOrFail($id);
        // update data admin perusahaan
        $admin_perusahaan->update($data);
        return $admin_perusahaan;
    }

    public function delete($id): AdminPerusahaan
    {
        // mencari data admin perusahaan berdasarkan id dan menghapusnya
        $admin = AdminPerusahaan::findOrFail($id);
        $admin->delete();
        return $admin;
    }

    // fitur search admin perusahaan
    public function handleSearch($query, $search)
    {
        // jika search kosong, kembalikan query tanpa modifikasi
        if (empty($search)) {
            return $query;
        }

        $query->where('deskripsi', 'like', "%{$search}%") // mencari berdasarkan deskripsi
            ->orWhere(function ($q) use ($search) {
                // mencari berdasarkan relasi user
                $q->orWhereRelation('user', function ($r) use ($search) {
                    $r->whereAny(['nama', 'email', 'telepon'], 'like', "%{$search}%");
                });
            });
    }

    // TESTING SEARCH FUNCTION
    // public function handleSearch($query, mixed $searchTerm, array $searchColumns, array $relations)
    // {
    //     if (empty($searchTerm)) {
    //         return $query;
    //     }

    //     return $query->whereAny($searchColumns, 'like', "%{$searchTerm}%")
    //         ->orWhere(function ($q) use ($relations, $searchTerm) {
    //             foreach ($relations as $relation => $columns) {
    //                 $q->orWhereRelation($relation, function ($r) use ($columns, $searchTerm) {
    //                     $r->whereAny($columns, 'like', "%{$searchTerm}%");
    //                 });
    //             }
    //         });
    // }

}