<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Magang;
use App\Models\Peserta;
use App\Models\Presensi;
use App\Models\Kehadiran;
use App\Models\Perusahaan;
use App\Models\RekapPerusahaan;
use App\Helpers\QueryFilterHelper;
use Illuminate\Support\Facades\DB;
use App\Interfaces\PerusahaanInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PerusahaanRepository extends BaseRepository implements PerusahaanInterface
{
    public function __construct(Perusahaan $model)
    {
        $this->model = $model;
    }

    public function getAll(): mixed
    {
        return $this->model->with('user', 'foto')->get();
    }

    public function getAllRekap(): Collection
    {
        return RekapPerusahaan::all();
    }

    public function show(mixed $id): mixed
    {
        return $this->model->with('user')->find($id);
    }


    public function findByUser($id): ?Perusahaan
    {

        return Perusahaan::where('id_user', $id)->first();
    }

    public function create(array $data): ?Perusahaan
    {
        return Perusahaan::create([
            'id_user' => auth('sanctum')->user()->id,
            'deskripsi' => $data['deskripsi'] ?? null,
            'provinsi' => $data['provinsi'],
            'kota' => $data['kota'],
            'kecamatan' => $data['kecamatan'],
            'alamat' => $data['alamat'],
            'kode_pos' => $data['kode_pos'],
            'website' => $data['website'],
            'nama_penanggung_jawab' => $data['nama_penanggung_jawab'],
            'nomor_penanggung_jawab' => $data['nomor_penanggung_jawab'],
            'jabatan_penanggung_jawab' => $data['jabatan_penanggung_jawab'],
            'email_penanggung_jawab' => $data['email_penanggung_jawab'],
            'tanggal_berdiri' => $data['tanggal_berdiri'],
            'legalitas_perusahaan' => $data['legalitas_perusahaan'] ?? null,
            'npwp_perusahaan' => $data['npwp_perusahaan'] ?? null,
            'profil_background' => $data['profil_background'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'nama' => $data['nama'] ?? null,
            'telepon' => $data['telepon'] ?? null,
        ]);
    }

    public function update(mixed $id, array $data): Perusahaan
    {
        $perusahaan = $this->model->find($id);
        $perusahaan->update($data);
        return $perusahaan->refresh();
    }


    // public function delete($id): ?Perusahaan
    // {
    //     Perusahaan::findOrFail($id)->delete();
    // }

    public function updateProfileAdmin($perusahaanId, array $data)
    {
        $perusahaan = Perusahaan::with('user')->findOrFail($perusahaanId);
        $perusahaan->user->update($data);
        return $perusahaan->fresh(['user']);
    }
    public function getProfileAdmin(): mixed
    {
        return $this->model
            ->with(['user'])
            ->where('id_user', auth()->id())
            ->first();
    }

    public function getPesertaByPerusahaan(string $perusahaanId)
    {
        return Peserta::whereHas('user.cabang', function ($q) use ($perusahaanId) {
            $q->where('id_perusahaan', $perusahaanId);
        })->get();
    }

    public function getPerusahaanWithCounts(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Perusahaan::with([
            'user' => function ($q) {
                $q->select('id', 'nama', 'id_cabang_aktif');
            }
        ])
            ->withCount([
                'cabang as total_cabang',
                'peserta as total_peserta'
            ]);

        // Untuk search nama di tabel user karena relasi
        $searchTerm = $filters['search'] ?? '';
        unset($filters['search']);

       $searchColumns = ['nama', 'provinsi', 'kota', 'is_active'];

        // Filter by is_active
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', $filters['is_active']);
        }

        $this->applySearch($query, $searchTerm, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);
        QueryFilterHelper::applyFilters($query, $filters); // Dia gamau tampil kalo semisal disini pake search dari helper, jadi ku jadikan satu dengan search relasi di fungsi apply search


        return $query->paginate($perPage);
    }

    public function statusFiltering($query, array $filters = [])
    {
        $query->where('is_active', $filters['is_active']);
        return $query;
    }

    public function applySearch($query, $searchTerm, $searchColumns)
    {
        if (empty($searchTerm)) {
            return;
        }

        $query->where(function ($q) use ($searchTerm, $searchColumns) {
            // Search buat column kota, provinsi
            foreach ($searchColumns as $index => $column) {
                if ($index === 0) {
                    $q->where($column, 'like', "%{$searchTerm}%");
                } else {
                    $q->orWhere($column, 'like', "%{$searchTerm}%");
                }
            }

            // Search buat column nama, di tabel user
            $q->orWhereHas('user', function ($n) use ($searchTerm) {
                $n->where('nama', 'like', "%{$searchTerm}%");
            });
        });
    }


    public function searchAndFilter(?string $nama, ?string $lokasi)
    {
        $query = Perusahaan::query()->with('user', 'cabang'); // load relasi user & cabang saja

        if ($nama) {
            $query->whereHas('user', fn($q) => $q->where('nama', 'like', "%{$nama}%"));
        }

        if ($lokasi) {
            $query->where(function ($q) use ($lokasi) {
                $q->where('provinsi', 'like', "%{$lokasi}%")
                    ->orWhere('kota', 'like', "%{$lokasi}%")
                    ->orWhere('kecamatan', 'like', "%{$lokasi}%");
            });
        }

        $data = $query->get();

        // mapping peserta manual
        $data->each(function ($perusahaan) {
            $perusahaan->peserta = $perusahaan->user
                ? $perusahaan->user->peserta()->get() // ambil peserta via user
                : collect([]);
        });

        return $data;
    }

    public function paginate(int $perPage = 10)
    {
        return Perusahaan::with('user')->paginate($perPage);
    }
    // detail list cabang by perusahaan
    public function getCabangByPerusahaan($perusahaanId)
    {
        return Cabang::where('id_perusahaan', $perusahaanId)
            ->withCount('peserta')
            ->orderBy('nama_cabang')
            ->get(['id', 'nama_cabang', 'lokasi', 'id_perusahaan']);
    }

    // list cabang by perusahaan pagination
    public function getCabangByPerusahaanPaginated($perusahaanId, $perPage = 10)
    {
        return Cabang::where('id_perusahaan', $perusahaanId)
            ->withCount('peserta')
            ->orderBy('nama_cabang')
            ->paginate($perPage);
    }

    public function changeStatus($id, bool $status): Perusahaan // data yang dikembalikan harus dari model perusahaan
    {
        $perusahaan = Perusahaan::findOrFail($id); // ambil data perusahaan by id
        $perusahaan->is_active = $status;
        $perusahaan->save();

        return $perusahaan; // kembalikan data perusahaan
    }

    // detail perusahaan role superadmin
    public function getDetailPerusahaan($id)
    {
        return Perusahaan::with([
            'cabang' => function ($q) {
                $q->select('id', 'nama', 'alamat', 'id_perusahaan');
            },
            'user:id,id_cabang_aktif'
        ])
            ->withCount([
                'cabang as total_cabang',
                'peserta as total_peserta'
            ])
            ->select('id', 'nama', 'logo', 'provinsi', 'kota', 'is_active', 'created_at')
            ->findOrFail($id);
    }

    public function findById($id)
    {
        return Perusahaan::find($id);
    }

    //show data perusahaan
    public function showPerusahaan()
    {
        $user = auth()->user(); // ambil user yang login
        if (!$user) {
            return null;
        }

        // ambil perusahaan dengan relasi user
        return Perusahaan::with('user')->where('id_user', $user->id)->first();
    }
}
