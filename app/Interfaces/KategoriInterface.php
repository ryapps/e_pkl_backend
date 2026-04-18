<?php

namespace App\Interfaces;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Collection;

interface KategoriInterface
{
    public function getAll(): Collection;

    public function find(int $id): ?Kategori;

    public function create(array $data): ?Kategori;

    public function update(int $id, array $data): Kategori;

    public function delete(int $id): void;
}
