<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use App\Models\User;
use Illuminate\Support\Collection;

interface UserInterface extends CreateInterface, DeleteInterface
{
    public function find(string $email): ?User;

    public function findId(string $id): ?User;

    public function update(string $id, array $data): User;

    public function firstOrCreateByEmail(array $attributes, array $values): User;

    public function getAdminByCabang(int $id);

    public function getPendingUsersForApproval(string $role): Collection;

    public function approveUser(string $userId, array $data);
    public function getUser();
    public function assignRole(User $user, string $role): void;
    public function handleSorting($query, array $filters, $relation);
}
