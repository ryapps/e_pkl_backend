<?php

namespace App\Repositories;

use App\Interfaces\JurusanInterface;
use App\Models\Jurusan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class JurusanRepository implements JurusanInterface
{
    public function getAll(): Collection
    {
        return Jurusan::all();
    }

    public function find( $id): Jurusan
    {
         return Jurusan::findOrFail($id);
    }

    public function firstOrCreate(array $attributes): Jurusan
    {
        return Jurusan::firstOrCreate($attributes);
    }


    public function create(array $data): ?Jurusan
    {
        return Jurusan::create($data);
    }

    public function update(mixed $id, array $data): Jurusan
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update($data);
        return $jurusan;
    }

    public function delete(mixed $id): Model
    {
        $data = Jurusan::findOrFail($id);
        $data->delete();
        return $data;
    }
}
