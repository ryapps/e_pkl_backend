<?php

namespace App\Repositories;

use App\Models\AdminCabang;
use App\Helpers\QueryFilterHelper;
use Illuminate\Support\Facades\DB;
use App\Helpers\PaginateHelper;
use App\Interfaces\AdminCabangInterface;

class AdminCabangRepository implements AdminCabangInterface
{
    public function getAll()
    {
        return AdminCabang::all();
    }
    public function getAllPaginated(array $filters = [], int $perPage = 10)
    {
        $query = AdminCabang::with(['perusahaan']);

        $searchColumns = ['nama', 'email', 'nomor_hp'];

        $filters['relations'] = [
            'cabang' => ['nama'],
        ];

        // Delegasikan ke helper
        $query = QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        $query = QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');
        
        $perPage = $filters['per_page'] ?? $perPage;

        return $query->paginate($perPage);
    }


    public function findById($id)
    {
        return AdminCabang::with(['perusahaan'])->findOrFail($id);
    }

    public function getAvatar($id)
    {
        return AdminCabang::where('id', $id)->value('avatar');
    }

    public function create(array $data)
    {
        return AdminCabang::create($data);
    }

    public function updateById($id, array $data)
{
    $admin = AdminCabang::findOrFail($id);
    $admin->update($data);
    return $admin;
}


    public function deleteById($id)
    {
        $admin = AdminCabang::findOrFail($id);
        $admin->delete();
        return $admin;
    }   
}