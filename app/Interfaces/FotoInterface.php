<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use App\Models\Foto;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface FotoInterface
{
    public function getByTypeandReferenceId(string $type, int $id_referensi, $context): ?Foto;
    public function delete(string $id): void;
    public function create(mixed $id, $type, string $context, $path): ? Foto;
    public function update(mixed $id, $type, string $context, $path): Foto;
    public function find($idReferensi);
    public function findFotoLama($id, $type); // untuk mengambil data foto yang lama
}
