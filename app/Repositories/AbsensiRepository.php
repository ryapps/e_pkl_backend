<?php

namespace App\Repositories;

use App\Interfaces\AbsensiInterface;
use App\Models\Absensi;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class AbsensiRepository implements AbsensiInterface
{
    public function getAll(): Collection
    {
        return Absensi::where('id_peserta', auth('sanctum')->user()->peserta->id)->get();
    }

    public function find(mixed $id): ? Absensi
    {
        return Absensi::findOrFail($id);
    }

    public function findByDate($idPeserta, $tanggal)
    {
        return Absensi::where('id_peserta', $idPeserta)
            ->whereDate('tanggal', $tanggal)
            ->first();
    }

    public function findByPesertaTanggal($idPeserta, $tanggal)
    {
        return Absensi::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->with(['sesi', 'jamKantor', 'peserta'])
            ->first();
    }

    public function create(array $data): ? Absensi
    {
        return Absensi::create($data);
    }

    public function update(mixed $id, array $data): Absensi
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->update($data);
        return $absensi;
    }

    public function delete(mixed $id): Model
    {
        $data = Absensi::findOrFail($id);
        $data->delete();
        return $data;
    }

    public function countAbsensiByCabang(int $idCabang, int $bulan, int $tahun, string $status)
    {
        return Absensi::where('status', $status)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->whereHas('peserta.magang.lowongan', function ($query) use ($idCabang) {
                $query->where('id_cabang', $idCabang);
            })->count();
    }

    public function rekapTotal()
    {
        return [
            'total_absen' => Absensi::all()->count(),
            'total_hadir' => Absensi::where('status', 'hadir')->count(),
            'total_izin' => Absensi::whereIn('status', ['izin','sakit'])->count(),
            'total_alfa' => Absensi::where('status', 'alfa')->count(),
        ];
    }

    public function rekapToday()
    {
        return [
            'total_absen' => Absensi::whereDate('tanggal', today())->count(),
            'total_hadir' => Absensi::whereDate('tanggal', today())->where('status', 'hadir')->count(),
            'total_izin' => Absensi::whereDate('tanggal', today())->whereIn('status', ['izin','sakit'])->count(),
            'total_alfa' => Absensi::whereDate('tanggal', today())->where('status', 'alfa')->count(),
        ];
    }

    public function checkIzin(mixed $idPeserta, $tanggal)
    {
        return Absensi::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->whereNotIn('status', ['hadir', 'terlambat'])
            ->first();
    }

    public function createAbsensiMasuk(array $data): ?Absensi
    {
        return Absensi::create($data);
    }

    public function createAbsensiPulang(array $data): ?Absensi
    {
        return Absensi::updateOrCreate(
            [
                'id_peserta' => $data['id_peserta'],
                'tanggal' => $data['tanggal']
            ],
            $data
        );
    }
}