<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Magang;
use App\Models\Sekolah;
use App\Models\Postingan;
use App\Models\Perusahaan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Hash;
use App\Interfaces\SuperAdminInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SuperAdminRepository extends BaseRepository implements SuperAdminInterface
{

    // Profile
    // get profile akun Super Admin
    public function getProfile(): mixed
    {
        // ambil user yang sedang login (superadmin)
        $user = auth()->user();

        return $user;
    }

    // Dashboard
    public function AllParticipants()
    {
        // Buat query builder masing-masing model sekali
        $perusahaan = Perusahaan::query();
        $cabang     = Cabang::query();
        $mitra      = Sekolah::query();
        $admin      = User::role('superadmin');

        return [
            // PERUSAHAAN
            'total_perusahaan' => (clone $perusahaan)->count(),
            'yesterday_perusahaan' => (clone $perusahaan)
                ->whereDate('created_at', now()->subDay()->toDateString())
                ->count(),

            // CABANG
            'total_cabang' => (clone $cabang)->count(),
            'yesterday_cabang' => (clone $cabang)
                ->whereDate(
                    'created_at',
                    now()->subDay()->toDateString(),
                )->count(),

            // MITRA
            'total_mitra' => (clone $mitra)->count(),
            'yesterday_mitra' => (clone $mitra)
                ->whereDate(
                    'created_at',
                    now()->subDay()->toDateString(),
                )->count(),

            // ADMIN
            'total_admin' => (clone $admin)->count(),
            'yesterday_admin' => (clone $admin)
                ->whereDate(
                    'created_at',
                    now()->subDay()->toDateString(),
                )->count(),
        ];
    }

    //  Menampilkan data tren penambahan perusahaan
    public function trenPerusahaan()
    {
        $tren = Perusahaan::query()
            ->whereYear('created_at', now()->year)
            ->get()
            ->groupBy(fn($item) => $item->created_at->format('n'))
            ->map(fn($items) => $items->count());

        $namaBulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $result = [];

        // Ambil 5 bulan terakhir (termasuk bulan ini)
        for ($i = 4; $i >= 0; $i--) {
            $monthNumber = now()->subMonths($i)->format('n');
            $monthName   = $namaBulan[$monthNumber];

            $result[] = [
                'month_name' => $monthName,
                'count'      => $tren[$monthNumber] ?? 0,
            ];
        }

        return $result;
    }


    public function perusahaanCabangTerbanyak()
    {
        return Perusahaan::withCount('cabang')
            ->orderByDesc('cabang_count')
            ->take(5)
            ->get();
    }

    public function PerusahaanTerbaruGabung()
    {
        return Perusahaan::latest('created_at') // paling baru pertama
            ->take(5)
            ->get();
    }

    public function perusahaanPesertaMagangTerbanyak()
    {
        return Perusahaan::withCount('peserta')
            ->orderByDesc('peserta_count') // urutkan dari terbanyak
            ->take(5)                      // ambil 5 perusahaan teratas (optional)
            ->get();
    }

    public function statusLastActivity()
    {
        $admins = User::role(['superadmin', 'admin'])->get();

        return $admins->map(function ($admin) {
            $isOnline = $admin->last_activity >= now()->subMinutes(2);

            return [
                'model'         => $admin, // dikirim agar resource bisa akses field asli user
                'status'        => $isOnline ? 'online' : 'offline',
            ];
        });
    }

    public function totalPesertaByCabang($id)
    {
        return Magang::whereHas('lowongan', function ($q) use ($id) {
            $q->where('id_cabang', $id);
        })
            ->where('status', 'diterima')
            ->whereDate('selesai', '>=', now()->toDateString())
            ->count();
    }

    public function getCabangWithTotalPeserta()
    {
        return Cabang::select('id', 'nama')
            ->get()
            ->map(function ($cabang) {
                $cabang->total_peserta = $this->totalPesertaByCabang($cabang->id);
                return $cabang;
            });
    }

    // Manajemen Artikel
    public function createArtikel(): mixed
    {
        return Postingan::with('tag')->get();
    }

    
    public function findArtikel(mixed $id): mixed
    {
        return Postingan::with('tag')->findOrFail($id);
    }

    public function updateArtikel(mixed $id, array $data): mixed
    {
        $postingan = Postingan::findOrFail($id);
        $postingan->update($data);
        return $postingan;
    }

    public function deleteArtikel(mixed $id): mixed
    {
        return Postingan::destroy($id);
    }

    // Update avatar 
        public function updateProfile(array $data): array
    {
        $user = auth()->user();

        // Cek data password
        if (
            !empty($data['password_lama']) ||
            !empty($data['password_baru'])
        ) {

            // Jika salah satu diisi, dua-duanya wajib
            if (
                empty($data['password_lama']) ||
                empty($data['password_baru'])
            ) {
                throw ValidationException::withMessages([
                    'password' => 'Password lama dan password baru wajib diisi.'
                ]);
            }

            // Cek password lama
            if (!Hash::check($data['password_lama'], $user->password)) {
                throw ValidationException::withMessages([
                    'password_lama' => 'Password lama tidak sesuai.'
                ]);
            }

            // Cegah password baru sama dengan lama
            if (Hash::check($data['password_baru'], $user->password)) {
                throw ValidationException::withMessages([
                    'password_baru' => 'Password baru tidak boleh sama dengan password sebelumnya.'
                ]);
            }

            // Hash password baru
            $data['password'] = Hash::make($data['password_baru']);
        }

        // Bersihkan field sensitif
        unset($data['password_lama'], $data['password_baru']);

        // Perbarui data user
        $user->update($data);

        return [
            'user' => $user->fresh(),
        ];
    }

    public function updateAvatar(?UploadedFile $avatar): array
    {
        $user = auth()->user();

        if ($avatar) {

            // Hapus avatar lama (jika ada & valid)
            if (
                $user->avatar &&
                Storage::disk('public')->exists($user->avatar)
            ) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan avatar baru
            $path = $avatar->store('avatar', 'public');

            $user->avatar = $path;
            $user->save();
        }

        return [
            'user' => $user->fresh(),
        ];
    }

    // Detail Perusahaan Header
    public function getDetailPerusahaanHeaderById(string $id): Perusahaan
    {
        return Perusahaan::query()
            ->withCount([
                'cabang as total_cabang',
                'peserta as total_peserta',
            ])
            ->select([
                'id',
                'id_user',
                'nama',
                'provinsi',
                'kota',
                'is_active',
            ])
            ->findOrFail($id);
    }

    public function getCabangByIdPerusahaan(string $idPerusahaan)
    {
        return Cabang::query()
            ->where('id_perusahaan', $idPerusahaan)
            ->select('id', 'nama')
            ->orderBy('nama')
            ->get();
    }
    
    public function getStatistikKehadiranPerBulan(string $idPerusahaan, ?string $idCabang = null, ?int $tahun = null) {
        
        $tahun = $tahun ?? Carbon::now()->year;

        $query = DB::table('absensi')
            ->join('peserta', 'peserta.id', '=', 'absensi.id_peserta')
            ->where('peserta.id_perusahaan', $idPerusahaan)
            ->whereYear('absensi.tanggal', $tahun);

        if ($idCabang) {
            $query->where('peserta.id_cabang', $idCabang);
        }

        $rows = $query
            ->select('absensi.tanggal', 'absensi.status')
            ->get();

        // Statistik per bulan (key = bulan asli)
        $statistikPerBulan = $rows
            ->groupBy(fn ($item) => Carbon::parse($item->tanggal)->month)
            ->map(function ($items) {
                return [
                    'hadir' => $items->whereIn('status', ['hadir', 'terlambat'])->count(),
                    'izin'  => $items->whereIn('status', ['izin', 'sakit'])->count(),
                    'alfa'  => $items->where('status', 'alfa')->count(),
                ];
            });

        // Lengkapi 12 bulan
        return collect(range(1, 12))->map(function ($bulan) use ($statistikPerBulan) {
            return [
                'bulan' => $bulan,
                'hadir' => $statistikPerBulan[$bulan]['hadir'] ?? 0,
                'izin'  => $statistikPerBulan[$bulan]['izin'] ?? 0,
                'alfa'  => $statistikPerBulan[$bulan]['alfa'] ?? 0,
            ];
        });
    }


    public function getStatistikPesertaMagangPerBulan( string $idPerusahaan, ?string $idCabang, int $tahun) {

    // Query apabila user memasukkan id cabang atau tidak
        $baseQuery = Magang::query()

            // filter perusahaan
            ->where('id_perusahaan', $idPerusahaan)

            // relasi ke peserta → cabang
            ->whereHas('peserta', function ($q) use ($idCabang) {
                if ($idCabang) {
                    $q->where('id_cabang', $idCabang);
                }
            });

        $aktif = collect();
        $alumni = collect();

        // membuat rentang untul awal dan akhir bulan
        foreach (range(1, 12) as $bulan) {
            $awal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $akhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();

            // PESERTA AKTIF PADA BULAN TERSEBUT
            $totalAktif = (clone $baseQuery)
                ->whereDate('mulai', '<=', $akhir)
                ->where(function ($q) use ($awal) {
                    $q->whereNull('selesai')
                    ->orWhereDate('selesai', '>=', $awal);
                })
                ->count();

            // PESERTA ALUMNI (SELESAI DI BULAN TERSEBUT)
            $totalAlumni = (clone $baseQuery)
                ->whereBetween('selesai', [$awal, $akhir])
                ->count();

            $aktif->push([
                'bulan' => $bulan,
                'total' => $totalAktif,
            ]);

            $alumni->push([
                'bulan' => $bulan,
                'total' => $totalAlumni,
            ]);
        }

        return [
            'aktif' => $aktif,
            'alumni' => $alumni,
        ];
    }
} 