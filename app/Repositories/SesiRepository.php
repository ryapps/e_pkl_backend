<?php

namespace App\Repositories;

use App\Interfaces\SesiInterface;
use App\Models\Sesi;
use Illuminate\Database\Eloquent\Collection;

class SesiRepository implements SesiInterface
{
public function __construct(
        protected Sesi $model
    ){}

    public function getByPerusahaan(): Collection
    {
        return$this->model->withCount('sesiPeserta')->whereNull('id_cabang')->latest()->get();
    }

    public function getByCabang(): Collection
    {
        return$this->model->withCount('sesiPeserta')->latest()->get();
    }

    public function getById(string $id): ?Sesi
    {
        return$this->model->where('id', $id)->first();
    }

    public function create(array $data): Sesi
    {
        return$this->model->create($data);
    }

    public function update(string $id, array $data): Sesi
    {
        $sesi =$this->model->findOrFail($id);

        $sesi->update($data);

        return $sesi->fresh();
    }

    public function destroy(string $id): bool
    {
        $sesi =$this->model->findOrFail($id);

        return (bool) $sesi->delete();
    }

   
}