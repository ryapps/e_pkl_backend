<?php

namespace App\Repositories;

use App\Interfaces\MagangInterface;
use App\Models\Magang;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MagangRepository implements MagangInterface
{
    private Magang $model;
    public function __construct(Magang $model)
    {
        $this->model = $model;
    }

    public function getAll($id): Collection
    {
        return Magang::with('peserta', 'lowongan', 'foto')
            ->where('status', 'menunggu')
            ->whereHas('lowongan', function ($query) use ($id) {
                $query->where('id_cabang', $id);
            })
            ->orderByDesc('id')
            ->get();
    }

    public function statistikPeserta()
    {
        return [
            'total_alumni'     => $this->model->whereDate('selesai', '<', Carbon::today())->count(),
            'peserta_aktif'    => $this->model->where('status', 'diterima')
                ->whereDate('selesai', '>=', Carbon::today())
                ->count(),
            'peserta_menunggu' => $this->model->where('status', 'menunggu')->count(),
            'peserta_ditolak'  => $this->model->where('status', 'ditolak')->count(),
            'peserta_online'   => $this->model->where('status_magang', 'online')->count(),
            'peserta_offline'  => $this->model->where('status_magang', 'offline')->count(),
        ];
    }
    public function getPesertaByCabang($id_cabang)
    {
        return Magang::with('peserta', 'lowongan')
            ->whereHas('lowongan', function ($query) use ($id_cabang) {
                $query->where('id_cabang', $id_cabang);
            })
            ->where('status', 'diterima')
            ->WhereDate('selesai', '>=', Carbon::today())
            ->get();
    }

    public function countPesertaByPerusahaan($id_perusahaan)
    {
        return Magang::with('peserta', 'lowongan')
            ->whereHas('lowongan', function ($query) use ($id_perusahaan) {
                $query->where('id_perusahaan', $id_perusahaan);
            })
            ->where('status', 'diterima')
            ->WhereDate('selesai', '>=', Carbon::today())
            ->count();
    }

    public function countPesertaMenungguByPerusahaan($id_perusahaan)
    {
        return Magang::with('peserta', 'lowongan')
            ->whereHas('lowongan', function ($query) use ($id_perusahaan) {
                $query->where('id_perusahaan', $id_perusahaan);
            })
            ->where('status', 'menunggu')
            ->count();
    }

    public function countDiterimaByLowongan(string $lowonganId): int
    {
    return Magang::where('id_lowongan', $lowonganId)
        ->where('status', 'diterima')
        ->lockForUpdate()
        ->count();
    }

    public function countAlumniByPerusahaan($id_perusahaan)
    {
        return Magang::whereHas('lowongan', function ($query) use ($id_perusahaan) {
            $query->where('id_perusahaan', $id_perusahaan);
        })
            ->whereDate('selesai', '<', Carbon::today())
            ->count();
    }

    public function countPesertaPerBulan($id_cabang)
    {
        return Magang::whereHas('lowongan', function ($query) use ($id_cabang) {
            $query->where('id_cabang', $id_cabang);
        })
            ->selectRaw('MONTH(mulai) as bulan, COUNT(*) as total_peserta')
            ->groupBy('bulan')
            ->get();
    }

    public function findByPesertaAndCabang($id_peserta, $id_cabang)
    {
        return Magang::where('id_peserta', operator: $id_peserta)
            ->whereHas('lowongan', function ($query) use ($id_cabang) {
                $query->where('id_cabang', $id_cabang);
            })
            ->first();
    }

    public function updateByPesertaAndCabang($id_peserta, $id_cabang, array $data)
    {
        return Magang::where('id_peserta', $id_peserta)
            ->whereHas('lowongan', function ($query) use ($id_cabang) {
                $query->where('id_cabang', $id_cabang);
            })
            ->update($data);
    }

    public function find($id): ?Magang
    {
        return Magang::with([
            'peserta.user',
            'lowongan.divisi',
            'lowongan.cabang'
        ])->find($id);
    }

    public function findByPesertaId($id_peserta): ?Magang
    {
        return Magang::where('id_peserta', $id_peserta)->first();
    }

    public function alreadyApplyMagang($idPeserta, $idPerusahaan)
    {
    return Magang::where('id_peserta', $idPeserta)
        ->whereIn('status', ['diterima'])
        ->whereHas('lowongan', function ($query) use ($idPerusahaan) {
            $query->where('id_perusahaan', $idPerusahaan);
        })
        ->first();
    }

    public function alreadyApplyLowongan($idPeserta, $idLowongan)
    {
    return Magang::where('id_peserta', $idPeserta)
        ->whereIn('status', ['menunggu', 'ditolak'])
        ->whereHas('lowongan', function ($query) use ($idLowongan) {
            $query->where('id_lowongan', $idLowongan);
        })
        ->first();
    }

    public function create(array $data): ?Magang
    {
        return Magang::create($data);
    }

    public function updateStatus(string $id, array $data): Magang
    {
        $magang = Magang::findOrFail($id);

        $magang->peserta->update([
            'id_divisi' => $data['id_divisi'],
            'id_perusahaan' => $data['id_perusahaan']
        ]);

        $magang->update($data);

        return $magang->fresh(['peserta.user', 'lowongan.divisi', 'lowongan.cabang', 'lowongan.perusahaan']);
    }

    public function delete(mixed $id): Model
    {
        $data = Magang::findOrFail($id);
        $data->delete();
        return $data;
    }

    public function countPendaftar($lowonganId): int
    {
        return Magang::where('id_lowongan', $lowonganId)->count();
    }

    public function getMagangPerDivisi($id_cabang)
    {
        return Magang::select('id_divisi', DB::raw('COUNT(*) as total'))
            ->whereHas('lowongan', function ($query) use ($id_cabang) {
                $query->where('id_cabang', $id_cabang);
            })
            ->groupBy('id_divisi')
            ->with('divisi:id,nama')
            ->get();
    }

    public function countPendaftarPerCabangPerBulan($id_cabang)
    {
        return Magang::whereHas('lowongan', function ($query) use ($id_cabang) {
            $query->where('id_cabang', $id_cabang);
        })
            ->where('status', 'menunggu')
            ->selectRaw('MONTH(mulai) as bulan, COUNT(*) as total_pendaftar')
            ->groupBy('bulan')
            ->get();
    }
    public function approveMany(array $ids, string $status, string $noSurat)
    {
        $magangs = Magang::whereIn('id', $ids)->get();

        foreach ($magangs as $magang) {
            $magang->update([
                'status'   => $status,
                'no_surat' => $noSurat,
            ]);
        }

        return [
            'updated' => $magangs->count(),
            'data'    => $magangs,
        ];
    }

    public function getAllByPeserta()
    {
        $userId = auth()->user()->id;
        $magang = Magang::query()
            ->with('peserta', 'foto', 'lowongan', 'perusahaan', 'divisi')
            ->whereHas('peserta', function ($q) use ($userId) {
                $q->where('id_user', $userId);
            });

        return $magang->paginate(10);
    }
}
