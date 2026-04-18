<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use Illuminate\Http\Request;
use App\Interfaces\SuperAdminInterface;
use App\Http\Handlers\SuperAdminHandler;
use App\Repositories\SuperAdminRepository;
use App\Http\Resources\AdminOnlineResource;
use App\Interfaces\ProfileSuperAdminInterface;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Handlers\ProfileSuperAdminHandler;
use App\Http\Requests\ProfileSuperAdminRequest;
use App\Http\Resources\StatistikCabangResource;
use App\Http\Resources\DetailPerusahaanResource;
use App\Http\Resources\ProfileSuperAdminResource;
use App\Http\Resources\StatistikKehadiranResource;
use App\Http\Requests\ProfileSuperAdminAvatarRequest;
use App\Http\Resources\StatistikPesertaMagangResource;
use App\Http\Resources\PerusahaanTerbaruGabungResource;
use App\Http\Resources\ProfileSuperAdminAvatarResource;
use App\Http\Resources\ProfileSuperAdminUpdateResource;
use App\Http\Resources\TrenPenambahanPerusahaanResource;
use App\Http\Resources\PerusahaanCabangTerbanyakResource;
use App\Http\Resources\PerusahaanPesertaMagangTerbanyakResource;
use App\Http\Resources\SuperAdminDashboardAllParticipantsResource;

class SuperAdminController extends Controller
{
    protected SuperAdminHandler $handler;

     protected $repository;

    public function __construct(SuperAdminHandler $handler, SuperAdminRepository $repository)
    {
        $this->handler = $handler;
         $this->repository = $repository;
    }

    // Profile Superadmin
    // get profile akun super admin
    public function getProfile()
    {
        try {
            $data = $this->repository->getProfile();

            return Api::response(
                new ProfileSuperAdminResource($data),
                'Berhasil menampilkan profile akun super admin',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal menampilkan profile akun super admin' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    public function updateProfile(ProfileSuperAdminRequest $request)
    {
        try {
            $result = $this->repository->updateProfile($request->validated());

            return Api::response(
                new ProfileSuperAdminUpdateResource(
                    $result['user'],          // user object
                    $result['warning'] ?? null // warning jika password sama
                ),
                'Berhasil memperbarui profile super admin',
                Response::HTTP_OK
            );

        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal memperbarui profile super admin: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
    public function updateAvatar(ProfileSuperAdminAvatarRequest $request)
    {
        try {
            $result = $this->repository->updateAvatar(
                $request->file('avatar')
            );

            return Api::response(
                new ProfileSuperAdminAvatarResource($result['user']),
                'Berhasil memperbarui avatar super admin',
                Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal memperbarui avatar super admin: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Dashboard

    // menampilkan data total perusahaan, cabang, mitra, dan admin
    public function allParticipants()
    {
        try {
            $data = $this->repository->AllParticipants();
            return Api::response(
                new SuperAdminDashboardAllParticipantsResource($data),
                'Data All Participants berhasil di ambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // Menampilkan statistik tren perusahaan yang bertambah
    public function trenPerusahaan()
    {
        try {
            $data = $this->repository->trenPerusahaan();
            return Api::response(
                 TrenPenambahanPerusahaanResource::collection($data),
                'Data tren penambhan perusahaan berhasil di tampilkan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // menampilkan data perusahaan dengan cabang terbanyak
    public function perusahaanCabangTerbanyak()
    {
        try {
            $data = $this->repository->perusahaanCabangTerbanyak();
            return Api::response(
                PerusahaanCabangTerbanyakResource::collection($data),
                'Data perusahaan dengan cabang terbanyak berhasil di tampilkan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // Menampilkan data perusahaan dengan peserta terbanyak di perusahaan itu
    public function perusahaanPesertaMagangTerbanyak()
    {
        try {
            $data = $this->repository->perusahaanPesertaMagangTerbanyak();
            return Api::response(
                PerusahaanPesertaMagangTerbanyakResource::collection($data),
                'Data perusahaan peserta magang terbanyak berhasil di tampilkan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function perusahaanTerbaruGabung()
    {
        $data = $this->repository->PerusahaanTerbaruGabung();
        return Api::response(
            PerusahaanTerbaruGabungResource::collection($data),
            'Data perusahaan terbaru gabaung berhasil di tampilkan',
            Response::HTTP_OK
        );
    }

    public function adminOnline()
    {
        $data = $this->repository->statusLastActivity();
        return Api::response(
            AdminOnlineResource::collection($data),
            'Data admin online berhasil di ambil',
            Response::HTTP_OK
        );
    }

    // Detail perusahaan Bagian Header
     public function getDetailPerusahaanHeader(string $id)
    {
        try {
            $data = $this->repository->getDetailPerusahaanHeaderById($id);

            return Api::response(
                new DetailPerusahaanResource($data),
                'Berhasil mengambil detail perusahaan.',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function statistikKehadiran(Request $request, string $idPerusahaan)
    {
        try {
            $idCabang = $request->query('id_cabang');
            $tahun = (int) $request->query('tahun', now()->year);

            // 1. Ambil daftar cabang perusahaan (SELALU)
            $cabang = $this->repository
                ->getCabangByIdPerusahaan($idPerusahaan);

            // 2. Validasi id_cabang (kalau dikirim)
            if ($idCabang && !$cabang->contains('id', $idCabang)) {
                return Api::response(
                    null,
                    'Cabang tidak ditemukan pada perusahaan ini',
                    404
                );
            }

            // 3. Ambil nama cabang terpilih (TANPA QUERY TAMBAHAN)
            $namaCabang = null;

            if ($idCabang) {
                $cabangTerpilih = $cabang->firstWhere('id', $idCabang);
                $namaCabang = $cabangTerpilih?->nama;
            }

            // 4. Statistik kehadiran (VERSI BARU – ABSENSI)
            // status:
            // - hadir     => hadir + terlambat
            // - izin      => izin + sakit
            // - tidak hadir => alfa
            $statistik = $this->repository
                ->getStatistikKehadiranPerBulan(
                    $idPerusahaan,
                    $idCabang,
                    $tahun
                );


            return Api::response([
                'filter' => [
                    'tahun' => $tahun,
                    'id_cabang' => $idCabang,
                    'nama_cabang' => $namaCabang,
                    'keterangan' => $idCabang
                        ? "Data cabang {$namaCabang}"
                        : 'Data seluruh cabang',
                ],

                // dropdown cabang (TETAP)
                'cabang' => StatistikCabangResource::collection($cabang),

                // data chart (TETAP key-nya, isinya lebih kaya)
                'statistik' => new StatistikKehadiranResource($statistik),

            ], 'Berhasil mengambil statistik kehadiran', 200);

        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal mengambil statistik kehadiran: ' . $th->getMessage(),
                400
            );
        }
    }

    public function statistikPesertaMagang(Request $request, string $idPerusahaan) {
        try {
            
            $idCabang = $request->query('id_cabang');
            $tahun = (int) $request->query('tahun', now()->year);

            // 1. Ambil daftar cabang (untuk dropdown)
            $cabang = $this->repository
                ->getCabangByIdPerusahaan($idPerusahaan);

            // 2. Validasi id_cabang (jika dikirim)
            if ($idCabang && !$cabang->contains('id', $idCabang)) {
                return Api::response(
                    null,
                    'Cabang tidak ditemukan pada perusahaan ini',
                    404
                );
            }

            // 3. Ambil statistik dari repository
            $statistik = $this->repository
                ->getStatistikPesertaMagangPerBulan(
                    $idPerusahaan,
                    $idCabang,
                    $tahun
                );

            // 4. Ambil nama cabang (jika filter aktif)
            $namaCabang = null;
            if ($idCabang) {
                $namaCabang = $cabang
                    ->firstWhere('id', $idCabang)
                    ?->nama;
            }

            return Api::response([
                'filter' => [
                    'tahun' => $tahun,
                    'id_cabang' => $idCabang,
                    'nama_cabang' => $namaCabang,
                    'keterangan' => $idCabang
                        ? 'Data satu cabang'
                        : 'Data seluruh cabang',
                ],
                'cabang' => StatistikCabangResource::collection($cabang),
                'statistik' => new StatistikPesertaMagangResource ($statistik),
            ], 'Berhasil mengambil statistik peserta magang', 200);

        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal mengambil statistik peserta magang: ' . $th->getMessage(),
                400
            );
        }
    }
}