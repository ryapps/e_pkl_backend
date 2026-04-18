<?php

namespace App\Interfaces;

use Illuminate\Http\Request;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use Illuminate\Pagination\LengthAwarePaginator;

interface KehadiranInterface extends CreateInterface, DeleteInterface, FindInterface, UpdateInterface
{
    public function getAllKehadiran(array $filters = [], int $perPage = 10): LengthAwarePaginator;
    public function findByDate(string $idPeserta, $tanggal);

    public function updateTanggal(Request $request, $id);
}
