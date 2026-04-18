<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\JadwalPresentasiInterface;
use App\Models\JadwalPresentasi;

class JadwalPresentasiRepository implements JadwalPresentasiInterface
{
    public function getAll(array $filters = [])
    {
      $query = JadwalPresentasi::query();
        // Kolom yang bisa di-search
        $searchColumns = ['judul'];

        // Apply search (judul)
        $query = QueryFilterHelper::applyFilters(
            $query,
            $filters,
            $searchColumns
        );

        // Filter tipe (offline / online)
        if (!empty($filters['tipe'])) {
            $query->where('tipe', $filters['tipe']);
        }

        // Sorting berdasarkan tanggal
        $query = QueryFilterHelper::applySorting(
            $query,
            $filters,
            'tanggal',  // default sort column
            'desc'      // default terbaru
        );

        //SortBy (terbaru/terlama)
        if (!empty($filters['sortBy'])) {

        if ($filters['sortBy'] === 'terbaru') {
            $query->orderBy('tanggal', 'desc');
        }

        if ($filters['sortBy'] === 'terlama') {
            $query->orderBy('created_at', 'asc');
        }

        } else {
            // Default: terbaru
            $query->orderBy('created_at', 'desc');
        }

         return $query->get();
    }

    public function find($id)
    {
        return JadwalPresentasi::where('id', $id)->get();
    }

    public function findUpdate($id)
    {
        return JadwalPresentasi::where('id', $id)->findOrFail($id);
    }

    public function create(array $data): ?JadwalPresentasi
    {
        return JadwalPresentasi::create($data);
    }

    public function update($id, array $data): ?JadwalPresentasi
    {
        $model = JadwalPresentasi::find($id);
        if (!$model) {
            return null;
        }

        $model->update($data);
        return $model;
    }

    public function delete($id): JadwalPresentasi
    {
        $jadwal = JadwalPresentasi::findOrFail($id);

        // Hapus semua presentasi terkait
        $jadwal->presentasi()->delete();

        // Hapus jadwal presentasi itu sendiri
        $jadwal->delete();

        return $jadwal;
    }

    public function filterByMentor(string $view, string $tanggal, string $idMentor)
    {
        $query = JadwalPresentasi::where('id_mentor', $idMentor);

        switch (strtolower($view)) {
            case 'harian':
                $query->whereDate('tanggal', $tanggal);
                break;

            case 'mingguan':
                $startOfWeek = \Carbon\Carbon::parse($tanggal)->startOfWeek();
                $endOfWeek = \Carbon\Carbon::parse($tanggal)->endOfWeek();
                $query->whereBetween('tanggal', [$startOfWeek, $endOfWeek]);
                break;

            case 'bulanan':
                $query->whereMonth('tanggal', \Carbon\Carbon::parse($tanggal)->month)
                    ->whereYear('tanggal', \Carbon\Carbon::parse($tanggal)->year);
                break;

            default:
                throw new \InvalidArgumentException('View harus salah satu dari: harian, mingguan, bulanan');
        }

        return $query->orderBy('tanggal', 'asc')->get();
    }
}