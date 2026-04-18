<?php

namespace App\Repositories;

use App\Models\User;
use App\Interfaces\UserInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class UserRepository implements UserInterface
{
    public function getAdminByCabang(int $id): Collection
    {
        return User::where('id_cabang', $id)->get();
    }

    public function find(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findId(string $id): ?User
    {
        return User::findOrFail($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function firstOrCreateByEmail(array $attributes, array $values): User
    {
        return User::firstOrCreate($attributes, $values);
    }

    public function update(string $id, array $data): User
    {
        return tap(User::findOrFail($id))->update($data);
    }
    
    public function delete(mixed $id): Model
    {
        $user = User::findOrFail($id);
        $user->roles()->detach();
        $user->delete();
        return $user;   
    }

    public function getPendingUsersForApproval(string $role): Collection
    {
        return User::role($role)
            ->where('is_approved', false)
            ->get();
    }

    public function approveUser(string $userId, array $data): bool
    {
        return User::findOrFail($userId)->update($data);
    }

    public function getUser()
    {
        $user = auth()->user();
        return User::findOrFail($user->id);
    }

    public function assignRole(User $user, string $role): void
    {
        $user->assignRole($role);
    }

    public function handleSorting($query, array $filters, $relation)
    {
        // kalo gada sort by makan kembalikan tanpa ubah apa apa
        if (empty($filters['sort_by']) || $filters['sort_by'] !== 'nama_peserta') {
            return $query;
        }

        // untuk mengecek apakah sort direction nya ada atau tidak, jika tidak ada maka buat desc
        $direction = strtolower($filters['sort_direction']) === 'desc'
            ? 'desc'
            : 'asc';

        // untuk order by / sort by
        $query->orderBy(
            User::select('users.nama')
                ->join('peserta', 'peserta.id_user', '=', 'users.id')
                ->whereColumn('peserta.id', $relation),
            $direction
        );

        return $query;
    }
}
