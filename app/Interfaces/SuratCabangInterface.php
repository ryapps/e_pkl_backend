<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\UpdateInterface;

interface SuratCabangInterface extends CreateInterface, FindInterface, UpdateInterface, DeleteInterface
{
    public function getAllSPByCabang(string $idCabang, array $filters, int $perPage = 14);

    public function detailDataSP(string $id);

    public function getLastSPModel($idCabang = null, $year = null);
}
