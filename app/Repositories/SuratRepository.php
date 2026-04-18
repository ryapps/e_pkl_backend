<?php

namespace App\Repositories;

use App\Models\Surat;
use App\Helpers\QueryFilterHelper;
use App\Helpers\SuratFilterHelper;
use App\Interfaces\SuratInterface;
use App\Models\SuratPenerimaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class SuratRepository implements SuratInterface
{

    public function getAll(): Collection
    {
        return Surat::all();
    }

    public function find($id): ?Surat
    {
        return Surat::with('peserta', 'cabang')->find($id);
    }

    public function findByPeserta($id)
    {
        return Surat::with(['peserta', 'peserta.sekolah', 'cabang', 'cabang.perusahaan'])
            ->where('id_peserta', $id)
            ->first();
    }


    public function create(array $data): ?Surat
    {
        return Surat::create($data);
    }

    public function update(int $id, array $data): mixed
    {
        $surat = Surat::findOrFail($id);
        $surat->update($data);
        return $surat;
    }

    public function delete(mixed $id): Model
    {
        return Surat::findOrFail($id)->delete();
    }
    public function query(): Builder
    {
        return Surat::query();
    }

    public function getAllByPeserta(string $id_peserta, ?string $jenis = null): Collection
    {
        $query = $this->query()->where('id_peserta', $id_peserta);

        if ($jenis) {
            $query->where('jenis', $jenis);
        }

        return $query->get();
    }

    public function getStatsByCabang(int $id_cabang): array
    {
        return [
            'total' => $this->query()->where('id_cabang', $id_cabang)->count(),
            'penerimaan' => $this->query()
                ->where('id_cabang', $id_cabang)
                ->where('jenis', 'penerimaan')
                ->count(),
            'peringatan' => $this->query()
                ->where('id_cabang', $id_cabang)
                ->where('jenis', 'peringatan')
                ->count(),
        ];
    }

    // public function getSuratPenerimaanByCabangPaginate(string $idCabang, array $filters = [], int $perPage = 10): array
    // {
    //     $query = Surat::with([
    //         'peserta.user',
    //         'peserta.magang.divisi'
    //     ])->where('jenis', 'penerimaan')
    //         ->where('id_cabang', $idCabang);

    //     // Pakai helper filtering & pagination
    //     return SuratFilterHelper::apply($query,  $filters);
    // }

    // public function getSuratPenerimaanForExport(int $idCabang, array $filters = []): array
    // {
    //     $query = Surat::with([
    //         'peserta.user',
    //         'peserta.magang.divisi'
    //     ])->where('jenis', 'penerimaan')
    //         ->where('id_cabang', $idCabang);

    //     return SuratFilterHelper::apply($query,  $filters); // ambil semua tanpa pagination
    // }

    public function findWithRelations($id)
    {
        return Surat::with([
            'peserta',
            'peserta.sekolah',
            'cabang',
            'cabang.perusahaan'
        ])->find($id);
    }

    public function findBySuratId($id)
    {
        return Surat::with(['peserta', 'peserta.sekolah', 'cabang', 'cabang.perusahaan'])
            ->find($id);
    }

    public function queryByCabang(int $idCabang)
    {
        return Surat::with(['peserta.user', 'peserta.sekolah', 'cabang'])
            ->where('id_cabang', $idCabang);
    }

    public function getAllForExport()
    {
        return Surat::with(['peserta.user', 'cabang'])->get();
    }

    public function getAllWithFilter(
        ?string $id_cabang = null,
        ?string $jenis = null,
        array $filters = []
    ) {
        $user = auth()->user();

        $query = $this->query();
        $query->with([
            'peserta.user:id,nama',
            'peserta.foto' => fn($q) => $q->where('type', 'profile'),
        ]);

        if ($jenis === 'penerimaan') {
            $query->with('peserta.magang.lowongan.divisi');
        }

        if ($user->hasRole('perusahaan')) {
            $query->whereHas('cabang.perusahaan', function ($q) use ($user) {
                $q->where('id_user', $user->id);
            });
            if (!empty($id_cabang)) {
                $query->where('id_cabang', $id_cabang);
            }
        } elseif ($user->hasRole('admin')) {
            $query->where('id_cabang', $id_cabang);
        }

        if (!empty($jenis)) {
            $query->where('jenis', $jenis);
        }

        $query->with([
            'peserta.user:id,nama',
            'peserta.foto' => fn($q) => $q->where('type', 'profile'),
        ]);

        // filtering jurusan
        if (!empty($filters['jurusan'])) {
            $query->whereHas('peserta', function ($q) use ($filters) {
                $q->where('jurusan', 'like', '%' . $filters['jurusan'] . '%');
            });
        }

        if ($jenis === 'penerimaan') {
            $query->with('peserta.magang.lowongan.divisi');
            $query->with('peserta.magang.lowongan.divisi');
        }

        $filters['relations'] = [
            'peserta.user' => ['nama'],
        ];

        $filters['relations'] = [
            'peserta.user' => ['nama'],
        ];
        $searchTerm = $filters['search'] ?? '';
        unset($filters['search']);

        // unset filter sort_by kalau isinya "nama_peserta"
        if (isset($filters['sort_by']) && $filters['sort_by'] === 'nama_peserta') unset($filters['sort_by']);

        $this->handleSearch($query, $searchTerm);
        $this->handlerDateRange($query, $filters);

        QueryFilterHelper::applyFilters($query, $filters, ['keterangan_surat', 'no_surat', 'alasan']);
        QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');

        return $query;
    }

    // SURAT CABANG//

    //Ambil semua surat penerimaan di cabang tersebut
    public function getAllByCabang(string $id_cabang, ?string $jenis = null, bool $withPeserta = true, array $filters = [], int $perPage = 10)
    {
        $query = Surat::query()
            ->where('id_cabang', $id_cabang)
            ->with(['cabang.perusahaan.foto']);

        // Load peserta hanya kalau diaktifkan
        if ($withPeserta) {
            $query->with([
                'peserta.user',
                'peserta.magang.lowongan.divisi'
            ]);
        }
        // Filter bagian jenis surat(penerimaan/peringatan)
        if ($jenis) {
            $query->where('jenis', $jenis);
        }

        $searchColumns = [
            'no_surat',
            'peserta.user.nama',
            'peserta.magang.lowongan.divisi.nama'
        ];

        SuratFilterHelper::apply($query, $filters, $searchColumns);

        return $query->paginate($perPage);
    }

    //Ambil detail surat penerimaan di cabang tersebut
    public function getDetailPenerimaanByPeserta(string $id_peserta): mixed
    {
        return Surat::with([
            'peserta.user',
            'peserta.sekolah',
            'peserta.magangTerbaru.lowongan.divisi',
            'cabang.foto' // untuk logo
        ])
            ->where('id_peserta', $id_peserta)
            ->where('jenis', 'penerimaan')
            ->first();
    }

    public function getSuratByJenis($jenis, $currentYear, $currentMonth)
    {
        return Surat::where('jenis', $jenis)
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->count();
    }

    public function handleSearch($query, $search)
    {
        // jika search kosong, kembalikan query tanpa modifikasi
        if (empty($search)) {
            return $query;
        }

        $query->Where(function ($q) use ($search) {
            // mencari berdasarkan relasi user
            $q->orWhereRelation('peserta.user', function ($r) use ($search) {
                $r->whereAny(['nama', 'email'], 'like', "%{$search}%");
            });
        });
    }

    public function handlerDateRange($query, $filters)
    {
        // jika date range kosong, kembalikan query tanpa modifikasi
        if (empty($filters['selesai_from']) && empty($filters['selesai_to'])) {
            return $query;
        }

        $query->whereHas('magang', function ($q) use ($filters) {
            if (!empty($filters['selesai_from'])) {
                $q->where('selesai', '>=', $filters['selesai_from']);
            }
            if (!empty($filters['selesai_to'])) {
                $q->where('selesai', '<=', $filters['selesai_to']);
            }
        });
    }
}
