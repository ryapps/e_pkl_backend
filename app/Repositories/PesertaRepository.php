<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Jurnal;
use App\Models\Peserta;
use App\Models\PesertaDetail;
use App\Helpers\PaginateHelper;
use App\Helpers\QueryFilterHelper;
use App\Helpers\PesertaFilterHelper;
use App\Interfaces\PesertaInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Resources\JurnalProfilePesertaResource;
use App\Http\Resources\PesertaDetailProfileResource;

class PesertaRepository implements PesertaInterface
{
    public function getAll(): Collection
    {
        return Peserta::all();
    }

    public function getDivisiRoute($idCabang)
{
    return Peserta::with([
        'route',
        'magangAktif.divisi.kategori'
    ])
    ->whereHas('user', fn($q) => $q->where('id_cabang_aktif', $idCabang))
    ->get();
}


    public function getRouteById($id)
    {
        return Peserta::with([
            'user',
            'magang.divisi',
            'magang.mentor',
            'route.kategoriProyek', // pastikan relasi ini ada di model Route
            'revisi'
        ])->findOrFail($id);
    }

    public function getPesertaWithDetail(string $id): ?Peserta
    {
        // Cari peserta dulu, bisa pakai find
        $peserta = Peserta::find($id);

        if (!$peserta) return null; // Kalau peserta ga ada langsung return

        // Load relasi tapi pakai optional supaya ga error walau null
        $peserta->load([
            'user',
            'magang' => function ($q) {
                $q->with(['lowongan.divisi']);
            }
        ]);

        return $peserta;
    }

    public function getByDivisi($idDivisi)
    {
        return Peserta::with([
            'user',
            'magang.lowongan.divisi',
        ])
            ->whereHas('magang', function ($query) use ($idDivisi) {
                $query->where('status', 'diterima')
                    ->where('id_mentor', null)
                    ->whereHas('lowongan.divisi', function ($query) use ($idDivisi) {
                        $query->where('id_divisi', $idDivisi);
                    });
            })
            ->get();
    }

    public function getByProgress($idMentor): Collection
    {
        $peserta = Peserta::with([
            'user',
            'route.kategoriProyek',
            'magang.mentor',
            'revisi.progress',
            'foto'
        ])
            ->whereHas('magang.mentor', function ($query) use ($idMentor) {
                $query->where('id', $idMentor);
            })
            ->get();

        return $peserta;
    }

    public function getJurnalPeserta($idCabang)
    {
        return Peserta::with('jurnal')->whereHas('user', function ($query) use ($idCabang) {
            $query->where('id_cabang_aktif', $idCabang);
        })
            ->get();
    }

    public function getJurnalByPeriode(string $idPeserta, string $startDate, string $endDate)
    {
        $peserta = Peserta::with(['jurnal' => function ($q) use ($startDate, $endDate) {
            $q->whereBetween('tanggal', [$startDate, $endDate]);
        }])->find($idPeserta);

        // return Collection meski tidak ada jurnal
        return $peserta ? $peserta->jurnal : collect();
    }

    public function getKehadiranPeserta($idCabang)
    {
        return Peserta::with('kehadiran', 'absensi')->whereHas('user', function ($query) use ($idCabang) {
            $query->where('id_cabang_aktif', $idCabang);
        })
            ->get();
    }

    public function getDetailProgressByMentor($idMentor, $idPeserta)
    {
        return Peserta::with([
            'user',
            'route.kategoriProyek',
            'revisi.progress'
        ])->whereHas('magang.mentor', function ($query) use ($idMentor) {
            $query->where('id', $idMentor);
        })
            ->find($idPeserta);
    }

    public function find($id)
    {
        return Peserta::find($id);
    }


    public function create(array $data): ?Peserta
    {
        return Peserta::create($data);
    }

    public function update($id, array $data): Peserta
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->update($data);

        return $peserta;
    }

    public function delete(mixed $id): Model
    {
        return Peserta::findOrFail($id)->delete();
    }
    public function getByProgressPaginated($idMentor, int $offset, int $limit)
    {
        return Peserta::whereHas('magang', function ($q) use ($idMentor) {
            $q->where('id_mentor', $idMentor);
        })
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    public function countByProgress($idMentor)
    {
        return Peserta::whereHas('magang', function ($q) use ($idMentor) {
            $q->where('id_mentor', $idMentor);
        })->count();
    }

    // Update divisi dan mentor peserta
    public function getPesertaWithMagangTerbaru($id)
    {
        return Peserta::with('magangTerbaru')->find($id);
    }

    // Update divisi dan mentor peserta
    public function updateDivisi($magang, array $data)
    {
        return $magang->peserta->update([
            'id_divisi' => $data['id_divisi'],
            'id_mentor' => $data['id_mentor'],
        ]);
    }

    public function updateDescription($idPeserta, ?string $description)
    {
        $peserta = Peserta::findOrFail($idPeserta);
        $peserta->description = $description;
        $peserta->save();

        return $peserta;
    }

    public function getDetailByUserId($idUser)
    {
        return PesertaDetail::where('id_user', $idUser)->first();
    }

    public function saveDetail(PesertaDetail $detail)
    {
        $detail->save();
        return $detail;
    }
    public function getAllWithFilterPaginated(array $filters = [], int $perPage = 10)
    {
        $query = Peserta::query()
            ->with('user', 'route');
        $searchColumns = ['nomor_identitas', 'nama', 'sekolah'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters,'created_at', 'desc');

        return $query->paginate($perPage);
    }

    //  Mengambil semua peserta dengan relasi
    public function getPesertaByCabang(string $idCabang, array $filters = [], int $perPage)
    {
        $query = Peserta::with(['magang.divisi', 'user'])
            ->whereHas('user', function ($q) use ($idCabang) {
                $q->where('id_cabang_aktif', $idCabang); // filter cabang lewat relasi user
            });

        // Filter status_magang khusus
        if (!empty($filters['status_magang'])) {
            $today = now()->toDateString();

            if ($filters['status_magang'] === 'aktif') {
                $query->whereHas('magang', function ($mq) use ($today) {
                    $mq->whereDate('mulai', '<=', $today)
                        ->whereDate('selesai', '>=', $today);
                });
            }

            if ($filters['status_magang'] === 'alumni') {
                $query->whereHas('magang', function ($mq) use ($today) {
                    $mq->whereDate('selesai', '<', $today);
                });
            }
        }

        // Kolom peserta yang bisa dicari
        $searchColumns = ['nomor_identitas', 'nama', 'sekolah'];

        // Relasi yang bisa dicari
        $relationSearch = [
            'user' => ['nama', 'email'],
            'magang.divisi' => ['nama'],
        ];


        $manualFilters = [
            'search'        => $filters['search'] ?? null,
            'relations'     => $relationSearch,
            'date_relation' => 'magang',
            'date_column'   => 'created_at',

            'date_from'     => $filters['date_from'] ?? null,
            'date_to'       => $filters['date_to'] ?? null,
        ];

        // dd($manualFilters);die;


        // Gunakan helper untuk apply search & filter lain
        $query = QueryFilterHelper::applyFilters($query, $manualFilters, $searchColumns);

        // Sorting default
        $query = QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');

        // Mapping output agar format sama seperti sebelumnya
        return $query->paginate($perPage);
    }

    // Mengambil detail peserta cabang
    public function getDetailPesertaByCabang($idPeserta)
    {
        return Peserta::with([
            'user',
            'user.cabang',
            'magang',
            'magang.perusahaan',
            'magang.cabang',
            'magang.mentor',
            'magang.divisi',
            'magang.mentor.user',
            'rekapKehadiran',
            'project.kategoriProyek',
            'SuratPeringatan',
            'project.kategoriProyek',
            'SuratPeringatan',
        ])
            ->where('id', $idPeserta)
            ->first();
    }


    public function findWithRelations(string $id, array $relations)
    {
        return Peserta::with($relations)->find($id);
    }

    public function getByPerusahaan(string $idPerusahaan, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Peserta::with([
            'user',
            'sekolah',
            'magang.lowongan.divisi',
            'magang.lowongan.perusahaan',
            'mentor',
    
        ])
            ->whereHas('magang.lowongan.perusahaan', function ($q) use ($idPerusahaan) {
                $q->where('id', $idPerusahaan);
            });

        // Apply filter helper (lebih rapi)
        $query = PesertaFilterHelper::apply($query, $filters);
        // QueryFilterHelper::applyFilters($filters);

        return $query->paginate($perPage);
    }
    public function getPesertaWithDetailPerusahaan(string $id): ?Peserta
    {
        $peserta = Peserta::with([
            'user',
            'sekolah',
            'magang.lowongan.divisi.perusahaan',
            'magang.mentor',
        ])->find($id);

        return $peserta; // bisa null kalau tidak ditemukan
    }
    // get detail profile by peserta id
    public function getDetailProfileByPesertaId($idPeserta)
    {
        // memanggil relasi yang dibutuhkan
        return Peserta::with([
            'user:id,nama,email,avatar',
            'magangTerbaru',
            'jurnal:id,id_peserta,judul,bukti,deskripsi,tanggal,created_at,updated_at',
            'project:id,id_peserta,id_kategori_proyek,nama,status,deskripsi,mulai,selesai,created_at,updated_at',
            'project.kategoriProyek:id,nama',
            'divisi:id,nama',
            'divisi.mentor:id,id_divisi,id_user',
            'divisi.mentor.user:id,nama',
            'rfid:id,id_peserta,rfid_code',
            'cabang:id,nama,id_perusahaan',
            'cabang.perusahaan:id,id_user',
            'cabang.perusahaan.user:id,nama',
        ])
            ->select('id', 'sekolah', 'nomor_identitas', 'id_user', 'id_divisi', 'id_cabang')
            ->find($idPeserta);
    }

    public function getJurnalByPesertaId($idPeserta, array $filters = [])
    {
        $query = Jurnal::where('id_peserta', $idPeserta)
            ->select(
                'id',
                'id_peserta',
                'judul',
                'bukti',
                'deskripsi',
                'tanggal',
                'created_at',
                'updated_at'
            );

        $query = QueryFilterHelper::applySorting(
            query: $query,
            filters: $filters,
            defaultSort: 'tanggal',
            defaultDirection: 'desc'
        );

        return $query->paginate(7);
    }

    // function menghitung total peserta untuk detail statistik perusahaan role superadmin
    public function countPeserta($perusahaanId)
    {
        return Peserta::whereHas('cabang', function ($q) use ($perusahaanId) {
            $q->where('id_perusahaan', $perusahaanId);
        })->count();
    }
    // function statistik peserta untuk detail statistik perusahaan role superadmin
    public function statistikPeserta($perusahaanId)
    {
        // Ambil semua peserta dari perusahaan ini
        $peserta = Peserta::whereHas('cabang', function ($q) use ($perusahaanId) {
            $q->where('id_perusahaan', $perusahaanId);
        })->get();

        // Group by bulan menggunakan Collection
        return $peserta->groupBy(function ($item) {
            return $item->created_at->format('n'); // n = bulan tanpa leading zero (1-12)
        })
            ->map(function ($group, $bulan) {
                return (object) [
                    'bulan' => (int) $bulan,
                    'total' => $group->count()
                ];
            })
            ->sortBy('bulan')
            ->values(); // Reset index
    }

    public function getDetailPesertaByPerusahaan($idPeserta)
    {
        return Peserta::with([
            'user',
            'foto',
            'user.cabang',
            'magang',
            'magang.perusahaan',
            'magang.cabang',
            'magang.mentor',
            'magang.divisi',
            'magang.mentor.user',
            'rekapKehadiran',
            'project.kategoriProyek',
            'SuratPeringatan',
            'project.kategoriProyek',
            'jurnal',
        ])
            ->where('id', $idPeserta)
            ->first();
    }

    public function getByMentor(string $idMentor, array $filters = [], int $perPage = 10)
    {
        // membuat query dengan relasi divisi dan user
        $query = Peserta::with(['foto', 'user', 'divisi'])->where('id_mentor', $idMentor);

        $searchColumns = ['nama', 'sekolah'];

        // menerapkan filter dan sorting menggunakan helper
        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        // mengembalikan data dengan pagination
        return $query->paginate($perPage);
    }

    //ambil detail jurnal peserta perusahaan
    public function findById(string $idJurnal): Jurnal
    {
        return Jurnal::query()
            ->with(['peserta.user'])
            ->findOrFail($idJurnal);
    }
}