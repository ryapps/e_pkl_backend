<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use Illuminate\Database\Eloquent\Model;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Eloquent\UpdateInterface;

interface RfidInterface extends GetAllInterface, CreateInterface, FindInterface, UpdateInterface, DeleteInterface
{
    // Sesuai base interface, gunakan string untuk UUID
    public function create(array $data): ?Model;
    public function findByPesertaId(string $idPeserta): ?Model;
    public function getWithFilters(array $filters);
    public function findByRfidCode(mixed $rfidCode);
}