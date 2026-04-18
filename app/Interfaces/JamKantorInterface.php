<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use Illuminate\Database\Eloquent\Collection;
use App\Models\JamKantor;

interface JamKantorInterface extends GetAllInterface, CreateInterface, DeleteInterface, FindInterface, UpdateInterface
{
    public function getAll($idPerusahaan, $idCabang = null): Collection;

    public function getJamKantorToday(string $idCabang);

    public function createForCabang(mixed $data): JamKantor;

    public function findByCabangAndHari(string $idCabang, string $hari): ?JamKantor;

    public function simpanJamKantor(array $data): JamKantor;

    public function updateByHari(array $data, string $hari, string $idCabang): JamKantor;

    public function findById(string $id): ?JamKantor;

    public function deleteByHari(string $hari);

    public function findByDay(string $hari);
    
    public function updateStatus(string $hari, string $status);

    public function updateOrCreateJamKantor(string $idSesi, array $jam);
}