<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;

interface LowonganInterface extends GetAllInterface, CreateInterface, DeleteInterface, FindInterface, UpdateInterface
{
    public function getByPerusahaan(string $perusahaanId, $filters, int $perPage = 10);
    public function getByCabang(string $cabangId, $filters, int $perPage = 10);
    public function getWithFilters(array $filters, int $perPage = 10);
}