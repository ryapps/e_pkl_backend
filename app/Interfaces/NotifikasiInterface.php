<?php

namespace App\Interfaces;

use App\Models\Notifikasi;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;

interface NotifikasiInterface extends  CreateInterface, DeleteInterface, FindInterface
{
    public function markAsRead(string $userId, string $id): ?Notifikasi;
    public function markAllAsRead(string $userId): bool;
    public function getAll();
}