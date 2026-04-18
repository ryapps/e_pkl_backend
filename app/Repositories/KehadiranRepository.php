<?php

namespace App\Repositories;

use App\Models\Absensi;

use App\Models\Kehadiran;
use Illuminate\Http\Request;
use App\Models\RekapKehadiran;
use App\Helpers\QueryFilterHelper;
use App\Helpers\AbsensiFilterHelper;
use App\Helpers\KehadiranFilterHelper;
use App\Interfaces\KehadiranInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class KehadiranRepository implements KehadiranInterface
{
    public function __construct(private AbsensiRepository $absensiRepo) {}

    public function getAllKehadiran(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $searchColumn = [
            'peserta.user.nama',
            'metode'
        ];

        $query = Kehadiran::with([
            'peserta',
            'peserta.user',
            'absensi',
        ]);

        $query = AbsensiFilterHelper::apply($query, $filters, $searchColumn); //  untuk filter berdasarkan tanggal dan search nama, status
        $query = QueryFilterHelper::applySorting($query, $filters, 'tanggal', 'asc'); // untuk sorting/mengurutkan berdasarkan tanggal

        return $query->paginate($perPage);
    }

    public function find(mixed $id): ?Kehadiran
    {
        return Kehadiran::findOrFail($id)->first();
    }

    public function create(array $data): ?Kehadiran
    {
        $kehadiran = Kehadiran::firstOrCreate($data);
        return $kehadiran->load('peserta.user','absensi');
    }

    public function findByDate(string $idPeserta, $tanggal)
    {
        return Kehadiran::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->first();
    }

    public function update(mixed $id, array $data): Kehadiran
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $kehadiran->update($data);
        return $kehadiran;
    }

    public function delete(mixed $id): Kehadiran
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $kehadiran->delete();

        return $kehadiran;
    }

    public function updateTanggal(Request $request, $id)
    {
        $absensi = Kehadiran::findOrFail($id);
        $absensi->tanggal = $request->tanggal;
        $absensi->save();

        return $absensi;
    }
}
