<?php

namespace App\Repositories;

use App\Models\Presentasi;
use App\Helpers\PresentasiHelper;
use App\Models\Jadwal_Presentasi;
use App\Helpers\QueryFilterHelper;
use App\Helpers\AbsensiFilterHelper;
use App\Helpers\KehadiranFilterHelper;
use App\Interfaces\PresentasiInterface;
use App\Models\JadwalPresentasi;
use GuzzleHttp\Psr7\Query;
use Illuminate\Database\Eloquent\Collection;

class PresentasiRepository implements PresentasiInterface
{
    public function getAll(): Collection
    {
        return Presentasi::all();
    }

    public function index(array $filters = [], int $perPage = 10)
    {
        $query = Presentasi::query()->with([
            'jadwal',
            'peserta.route.kategoriProyek',
            ]);

            $searchColumns=[];
            // kolom dari tabel presentasi saja
            if (!empty($filters['search'])) {

            $search = $filters['search'];

            $query->whereHas('jadwal', function ($q) use ($search) {
                $q->where('tanggal', 'like', "%$search%")
                ->orWhere('waktu_mulai', 'like', "%$search%")
                ->orWhere('waktu_selesai', 'like', "%$search%")
                ->orWhere('tipe', 'like', "%$search%")
                ->orWhere('lokasi', 'like', "%$search%")
                ->orWhere('link_zoom', 'like', "%$search%");
            });
        }

    // Filter multi-projek (langsung dari kolom presentasi)
        if (!empty($filters['projek'])) {
            $allowedProjek = [
                'Tahap Pengenalan',
                'Tahap Dasar',
                'Tahap Pre Mini Project',
                'Tahap Mini Project',
                'Tahap Big Project',
                'Tahap Real Project',
            ];

            $projekInput = is_array($filters['projek']) ? $filters['projek'] : [$filters['projek']];

            $selectedProjek = array_filter(array_map(function($p) use ($allowedProjek) {
                $p = ucwords(strtolower(trim($p)));
                return in_array($p, $allowedProjek) ? $p : null;
            }, $projekInput));

            if (!empty($selectedProjek)) {
                $query->whereHas('peserta.route.kategoriProyek', function($q) use ($selectedProjek) {
                    $q->whereIn('nama', $selectedProjek); // filter berdasarkan kolom relasi
                });
            }
        }
        // Filter berdasarkan tipe (online/offline), bisa multi-select
        if (!empty($filters['tipe'])) {
            $allowedTipe = ['online', 'offline'];

            // pastikan tipe yang dikirim valid
            $selectedTipe = array_intersect((array) $filters['tipe'], $allowedTipe);

            if (!empty($selectedTipe)) {
                $query->whereHas('jadwal', function($q) use ($selectedTipe) {
                    $q->whereIn('tipe', $selectedTipe); // bisa lebih dari satu
                });
            }
        }
        
        $helperFilters = $filters;
        $helperFilters['search'] = null;

        // Apply QueryFilterHelper yang sudah ada
        $query = QueryFilterHelper::applyFilters($query, $helperFilters, $searchColumns);
        $query = QueryFilterHelper::applySorting($query, $helperFilters);

        return $query->paginate($perPage);
    }

    public function getPresentasiPeserta(string $id_peserta)
{
    return Presentasi::with([
        'jadwal'
    ])->where('id_peserta', $id_peserta)->get();
}

    public function find($id): ?Presentasi
    {
        return Presentasi::with([
            'peserta.user',
            'peserta',
            'jadwal',
            'peserta.kehadiran',
        ])->find($id);
    }

    public function create(array $data): ?Presentasi
    {
        return Presentasi::create([
            "id_peserta" => $data["id_peserta"],
            "projek" => $data["projek"],
            "id_jadwal_presentasi" => $data["id_jadwal_presentasi"],
        ]);
    }

    public function update($id, array $data): Presentasi
    {
        $presentasi = Presentasi::findOrFail($id);
        $presentasi->update($data);
        return $presentasi;
    }

    public function delete($id): Presentasi
    {
        $data = Presentasi::findOrFail($id);
        $data->delete();
        return $data;
    }

    public function store(array $data)
    {
        return Presentasi::create($data);
    }

    public function findByPesertaAndJadwal(string $id_peserta, int $id_jadwal_presentasi): ?Presentasi 
    {
        return Presentasi::where('id_peserta', $id_peserta)
            ->where('id_jadwal_presentasi', $id_jadwal_presentasi)
            ->first();
    }

    public function setStatus(string $id_jadwal_presentasi, string $id_peserta, bool $status)
    {
        return Presentasi::updateOrCreate(
            [
                'id_jadwal_presentasi' => $id_jadwal_presentasi,
                'id_peserta' => $id_peserta
            ],
            [
                'status' => $status
            ]
        );
    }

    public function getJadwalForPesertaByDivisi($idPeserta)
    {
        return JadwalPresentasi::query()
            ->whereHas('presentasi', function ($q) use ($idPeserta) {
                $q->where('id_peserta', $idPeserta);
            })
            ->with([
                'mentor',
                'presentasi' => function ($q) use ($idPeserta) {
                    $q->where('id_peserta', $idPeserta)
                    ->with('peserta');
                }
            ])
            ->latest('tanggal')
            ->get();
    }

}