<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Sesi;

interface SesiInterface
{
    public function getByPerusahaan(): Collection;

    public function getByCabang(): Collection;

    public function getById(string $id): ?Sesi;

    public function create(array $data): Sesi;

    public function update(string $id, array $data): Sesi;

    public function destroy(string $id): bool;

}