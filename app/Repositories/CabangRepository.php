<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Helpers\UploadHelper;
use App\Models\Cabang;
use App\Interfaces\CabangInterface;
use App\Models\User;
use App\Models\RekapCabang;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class CabangRepository implements CabangInterface
{
    public function getAll(): Collection
    {
        return Cabang::all();
    }

    // saya membuat baru yang ini
    public function getAlldata(array $filters = [], int $perPage = 10)
    {
        $query = Cabang::with('foto')->newQuery()->withCount([
            'peserta as total_peserta'
        ]);;

        $searchColumns = ['nama', 'provinsi', 'kota', 'is_active'];

        // Filter by is_active
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', $filters['is_active']);
        }

        QueryFilterHelper::applySorting($query, $filters);
        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);

        return $query->paginate($perPage);
    }

    public function getCabangByPerusahaanId($id)
    {
        return Cabang::with('foto')->where('id_perusahaan', $id)->get();
    }


    public function find(string $id): ?Cabang // Rev
    {
        return Cabang::find($id);
    }

    public function findProfilSett(mixed $id): ?Model // Nabrak rev jadi buat baru
    {
        return Cabang::find($id);
    }

    public function findByPerusahaan(int $id, $perusahaanId): ?Model // Menyesuaikan fungsi base interface
    {
        return Cabang::where('id', $id)->where('id_perusahaan', $perusahaanId)->first();
    }

    public function create(array $data): ?Cabang
    {
        return Cabang::create($data);
    }

    public function update(mixed $id, array $data): Model
    {
        $cabang = Cabang::findOrFail($id);
        $cabang->update($data);
        return $cabang;
    }

    public function delete(mixed $id): Model
    {
        $cabang = Cabang::findOrFail($id);
        $cabang->delete();
        return $cabang;
    }

    public function getProfileByUser($user)
    {
        if (empty($user->id_cabang_aktif)) {
            return null;
        }

        return Cabang::with('perusahaan') // eager load perusahaan
            ->where('id', $user->id_cabang_aktif)
            ->first();
    }

    public function updateProfile($cabangId, array $data)
    {
        $cabang = Cabang::findOrFail($cabangId);
        $cabang->update($data);
        return $cabang->fresh();
    }

    public function getPasswordRules()
    {
        return [
            'Setidaknya satu karakter huruf kecil',
            'Minimal 8 karakter - semakin banyak, semakin baik',
            'Setidaknya satu angka, simbol atau spasi'
        ];
    }

    // get data umum admin cabang
    public function getProfileDataAdminCabang($user)
    {
        // Eager load perusahaan untuk ambil deskripsi
        return User::with('perusahaan')
            ->where('id', $user->id)
            ->first();
    }

    // update data umum admin cabang
    public function updateProfileDataAdminCabang($user, array $userPayload, array $perusahaanPayload)
    {
        $user->update($userPayload);

        $cabang = $user->cabang;
        $perusahaan = $cabang->perusahaan;

        $perusahaan->update($perusahaanPayload);

        return $user->load([
            'perusahaan',
            'perusahaan.cabang'
        ]);
    }

    public function getDetailCabang($id)
    {
        $hariIni = Carbon::now()->locale('id')->dayName;
        // untuk pengambilan data cabang dan rekap cabang beserta relasi nya
        $cabang = Cabang::with('foto')->find($id);
        $rekapToday = RekapCabang::with([
        'jam_kantor' => function ($q) use ($hariIni) {
            $q->where('hari', $hariIni);
        }
    ])->where('id_cabang', $id)->first();

        // jam kerja hari ini
        $jam_kerja_today = $rekapToday?->jamkantor;

        // Ambil seluruh rekap + jam kantor
        $rekap = RekapCabang::with('jam_kantor')
            ->where('id_cabang', $id)
            ->get();

        return [
            'jam_kerja_today' => $jam_kerja_today,
            'rekap' => $rekap,
            'cabang' => $cabang,
        ];
    }
    // untuk detail statistik perusahaan role superadmin
    public function countCabang($perusahaanId)
    {
        return Cabang::where('id_perusahaan', $perusahaanId)->count();
    }
    // untuk detail statistik perusahaan role superadmin
    public function getListCabangByPerusahaan($perusahaanId)
    {
        return Cabang::where('id_perusahaan', $perusahaanId)
            ->select('id', 'nama', 'bidang_usaha', 'alamat')
            ->get();
    }
}
