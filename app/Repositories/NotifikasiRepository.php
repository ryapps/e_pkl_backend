<?php

namespace App\Repositories;

use App\Interfaces\NotifikasiInterface;
use App\Models\Notifikasi;

class NotifikasiRepository implements NotifikasiInterface
{
    public function getAll()
    {
        return Notifikasi::all();
    }

    public function find( $id): ?Notifikasi
    {
        return Notifikasi::findOrFail($id);
    }

    public function create(array $data): ?Notifikasi
    {
        return Notifikasi::create($data);
    }

    public function update(int $id, array $data): mixed
    {
        return Notifikasi::where('id', $id)->update([$data]);
    }

    public function delete( $id): Notifikasi
    {
        $data = Notifikasi::findOrFail($id);
        $data->delete();
        return $data;
    }

    /**
     * Tandai satu notifikasi sebagai dibaca
     */
   // NotifikasiRepository
    public function markAsRead(string $userId, string $id): ?Notifikasi
    {
        $notif = Notifikasi::where('id_user', $userId)
            ->where('id', $id)
            ->where('status', 0) // unread
            ->first();

        if (!$notif) {
            return null;
        }

        $notif->update([
            'status' => 1
        ]);

        return $notif->fresh(); // ambil data terbaru
    }



    /**
     * Tandai semua notifikasi sebagai dibaca
     */
    public function markAllAsRead(string $userId): bool
    {
        return (bool) Notifikasi::where('id_user', $userId)
            ->where('status', 'unread')
            ->update(['status' => 'read']);
    }
}