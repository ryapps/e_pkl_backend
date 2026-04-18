<?php

namespace App\Repositories;

use App\Interfaces\RevisiInterface;
use App\Models\Revisi;
use Illuminate\Database\Eloquent\Collection;

class RevisiRepository implements RevisiInterface
{
    public function getAll(): Collection
    {
        return Revisi::all();
    }

    public function find( $id): ?Revisi
    {
        return Revisi::with('progress')->findOrFail($id);
    }

    public function create(array $data): ?Revisi
    {
        return Revisi::create($data);
    }

    public function update( $id, array $data): Revisi
    {
        $revisi = Revisi::findOrFail($id);
        $revisi->update($data);
        return $revisi;
    }

    // Tambahkan method baru untuk RevisiHandler
    public function findByPeserta(string $pesertaId)
    {
        return Revisi::where('id_peserta', $pesertaId)
            ->orderBy('tahap_revisi')
            ->orderBy('no_urut')
            ->get();
    }

    public function findByIdsAndPeserta(array $revisiIds, string $pesertaId)
    {
        return Revisi::query()
            ->whereIn('no_urut', $revisiIds)
            ->where('id_peserta', $pesertaId)
            ->get();
    }

    public function updateChecklist(Collection $revisiItems, bool $isChecked, mixed $mentorId, $timestamp)
    {
        foreach ($revisiItems as $item) {
            $item->fill([
                'is_checked' => $isChecked,
                'checked_by' => $isChecked ? $mentorId : null,
                'checked_at' => $isChecked ? $timestamp : null,
            ])->save();
        }

        return $revisiItems;
    }
}