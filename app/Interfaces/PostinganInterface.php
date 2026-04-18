<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use Illuminate\Database\Eloquent\Collection;

interface PostinganInterface extends BaseInterface
{
    public function getFiltered(?string $from, ?string $to, ?string $tag, int $offset, int $limit): Collection;
    public function countFiltered(?string $from, ?string $to, ?string $tag): int;
    public function getVisibleForRole(string $role): Collection;
    public function getWithFIlters(array $filters = [], int $perPage = 10);
}
