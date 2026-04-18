<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;

interface AdminPerusahaanInterface extends DeleteInterface, FindInterface, GetAllInterface, UpdateInterface, CreateInterface
{
    // definisikan function yang harus ada di repository
    public function getByPerusahaan(int $id_perusahaan);
    public function getAllAdminPerusahaan(array $filters = [], int $perPage = 10);
}
