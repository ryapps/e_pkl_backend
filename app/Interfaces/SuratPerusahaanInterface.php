<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\UpdateInterface;

interface SuratPerusahaanInterface extends CreateInterface, FindInterface, UpdateInterface, DeleteInterface
{
    public function getAllSPByPerusahaan(string $idPerusahaan, array $filters, int $perPage = 14);

    public function detailDataSP(string $id);

    public function getLastSPModel($idPerusahaan = null);
}
