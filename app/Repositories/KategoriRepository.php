<?php

namespace App\Repositories;

use App\Interfaces\KategoriInterface;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Collection;

class KategoriRepository implements KategoriInterface
{
    public function getAll(): Collection
    {
        return Kategori::all();
    }

    public function find(mixed $id): ?Kategori
    {
        // findOrFail sudah mengembalikan 1 model, jadi tidak pakai ->first()
        return Kategori::findOrFail($id);
    }

    public function create(array $data): ?Kategori
    {
        // firstOrCreate langsung mengembalikan model
        return Kategori::firstOrCreate($data);
    }

    public function update(mixed $id, array $data): Kategori
    {
        $category = Kategori::findOrFail($id);
        $category->update($data);

        return $category;
    }

    public function delete(mixed $id): void
    {
        $category = Kategori::findOrFail($id);
        $category->delete();
    }
}
