<?php

namespace App\Interfaces;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface PiketInterface
{
    // Ambil 1 piket by ID
    public function findById(string $id);

    // Buat piket baru
    public function create(User $user, array $data): Model;

    // Update piket
    public function update(string $id, array $data): Model;

    // Hapus piket
    public function delete(string $id): void;

    public function cabangExists(string $cabangId): bool;
}