<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use Illuminate\Database\Eloquent\Collection;

interface RevisiInterface extends GetAllInterface, CreateInterface, FindInterface, UpdateInterface
{
    public function findByPeserta(string $pesertaId);
    public function findByIdsAndPeserta(array $revisiIds, string $pesertaId);
    public function updateChecklist(Collection $revisiItems, bool $isChecked, mixed $mentorId, $timestamp);
}