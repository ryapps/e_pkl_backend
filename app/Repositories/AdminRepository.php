<?php

namespace App\Repositories;

use App\Models\AdminCabang;
use App\Interfaces\AdminInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class AdminRepository implements AdminInterface
{
    public function getAll($id = null): Collection
    {
        return AdminCabang::where('id_cabang', $id)->get();
    }

    public function getByCabang($id_cabang)
    {
        return AdminCabang::where('id_cabang', $id_cabang)->get();
    }

    public function find($id): ?Admincabang
    {
        return AdminCabang::findOrFail($id);
    }

    public function findByUser($id): ?AdminCabang
    {
        return AdminCabang::where('id_cabang', $id)->first();
    }

    public function create(array $data): ?AdminCabang
    {
        return AdminCabang::create($data);
    }

    public function update($id, array $data): AdminCabang
    {
        $admin_cabang = AdminCabang::findOrFail($id);
        $admin_cabang->update($data);
        return $admin_cabang;
    }

    public function delete($id): Model
    {
        $data = AdminCabang::findOrFail($id);
        $data->delete();
        return $data;
    }
}