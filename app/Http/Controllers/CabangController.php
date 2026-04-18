<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\CabangHandler;
use App\Http\Handlers\RekapCabangHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Interfaces\CabangInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\CabangRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\CabangResource;
use App\Http\Resources\MainCabangResource;
use App\Http\Handlers\ProfileCabangHandler;
use App\Http\Handlers\ProfilSettingCabang;
use App\Http\Resources\RekapCabangResource;
use App\Http\Resources\TotalPesertaResource;
use App\Http\Resources\CabangProfileResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\UpdateCabangProfileRequest;
use App\Http\Requests\UpdatePasswordCabangRequest;
use App\Http\Resources\AdminCabangProfileResource;
use App\Http\Resources\ProfilSettingCabangResource;
use App\Http\Requests\UpdateAdminCabangProfileRequest;
use App\Http\Resources\KelolaCabangResource;
use App\Http\Resources\DaftarCabangResource;
use App\Interfaces\RekapCabangInterface;
use App\Repositories\CabangRepository;

class CabangController extends Controller
{
    public function __construct(

        private CabangHandler $handler,
        private RekapCabangHandler $rekapCabangHandler,
        private RekapCabangInterface $rekapCabangInterface,
        private ProfileCabangHandler $profileCabangHandler,
        private CabangInterface $cabangInterface,
        private CabangRepository $cabangRepository,
        private ProfilSettingCabang $profilSettingCabang,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $id_perusahaan = auth()->user()->perusahaan->id;
            $data = $this->cabangInterface->getCabangByPerusahaanId($id_perusahaan);

            return Api::response(CabangResource::collection($data), 'Berhasil mengambil data cabang');
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    public function getAllCabangSuperadmin(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $filters = $request->only(
                'search',
                'is_active',
                'sort_by',
                'sort_direction',
                'date_from',
                'date_to', 
            );
            $data = $this->cabangRepository->getAlldata($filters, $perPage);

            return Api::response(
                DaftarCabangResource::collection($data->items()),
                'Berhasil mengambil data cabang',
                200,
                ['meta' => PaginateHelper::getPaginate($data)]
            );
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    public function getDashboard()
    {
        try {
            $data = $this->rekapCabangInterface->getAllDashboard();
            return Api::response(RekapCabangResource::collection($data), 'Berhasil mengambil data jumlah.');
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function getAlldata()/**/
    {
        try {
            $data = $this->cabangInterface->getAlldata();
            return Api::response(
                $data,
                'Berhasil mengambil data cabang.'
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function getTotalPeserta() //untuk mengambil total peserta
    {
        try {
            $data = $this->rekapCabangInterface->getTotalPeserta();
            return Api::response(TotalPesertaResource::collection($data), 'Total Peserta berhasil diambil');
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CabangRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {

            $data = $this->handler->handleCreate($validated);

            DB::commit();
            return Api::response(new CabangResource($data), 'Cabang berhasil dibuat');
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $user = auth()->user();
            $data = $this->cabangInterface->findByPerusahaan($user->id_cabang_aktif, $user->perusahaan->id);

            return Api::response($data, 'Berhasil mengambil data cabang.');
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(CabangRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {

            $data = $this->handler->handleUpdate($validated, auth('sanctum')->user()->id_cabang_aktif);

            DB::commit();
            return Api::response($data, 'Cabang berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($cabang)
    {
        DB::beginTransaction();
        try {
            $this->handler->deleteCabang($cabang);

            DB::commit();
            return Api::response(null, 'Cabang berhasil dihapus');
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, $th->getMessage());
        }
    }

    public function setCabangAktif(Request $request)
    {
        DB::beginTransaction();
        try {
            $data = $this->handler->setCabangAktif($request->id);

            DB::commit();
            return Api::response($data, 'Berhasil akses cabang');
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), 404);
        }
    }

    public function getRekapCabang($cabangID = null)
    {
        try {
            return $this->rekapCabangHandler->getRekap($cabangID);
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage());
        }
    }

    public function findProfilSettingCabang()
    {
        try {
            $cabang = $this->profilSettingCabang->profilSettingHandler();

            return Api::response(
                new ProfilSettingCabangResource($cabang),
                'Berhasil mengambil data umum cabang',
            );
        } catch (\Throwable $e) {
            return Api::response('Gagal mengambil data umum cabang: ', $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function deleteCabang($id)
    {
        DB::beginTransaction();
        try {
            $this->profilSettingCabang->deleteCabang($id);

            DB::commit();
            return Api::response(
                null,
                'Berhasil menghapus cabang',
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response('Gagal menghapus cabang', $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // membuat function getProfileCabang
    public function Profile(Request $request)
    {
        try {
            $user = $request->user();

            $cabang = $this->cabangInterface->getProfileByUser($user);

            if (!$cabang) {
                return Api::response(
                    null,
                    'Cabang tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                CabangProfileResource::make($cabang),
                'Berhasil mengambil profil cabang',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal mengambil profil cabang: ' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }
    // membuat function updateProfilCabang
    public function updateProfile(UpdateCabangProfileRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            $user = $request->user();

            // Load relasi
            $user->load('perusahaan');

            if (!$user->perusahaan) {
                return Api::response(
                    null,
                    'User tidak memiliki perusahaan',
                    Response::HTTP_BAD_REQUEST
                );
            }

            $cabang = $this->cabangInterface->getProfileByUser($user);

            if (!$cabang) {
                return Api::response(
                    null,
                    'Cabang tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            $updated = $this->cabangInterface->updateProfile(
                $cabang->id,
                $validated
            );

            DB::commit();
            return Api::response(
                CabangProfileResource::make($updated),
                'Berhasil mengubah profil cabang',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal mengubah profil cabang: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
    // membuat function getPasswordInfoCabang
    public function passwordRules()
    {
        try {
            $rules = $this->cabangInterface->getPasswordRules();

            return Api::response(
                ['rules' => $rules],
                'Berhasil mengambil aturan password',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal mengambil aturan password' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
    // membuat function updatePasswordCabang
    public function updatePassword(UpdatePasswordCabangRequest $request) // Ganti nama class
    {
        DB::beginTransaction();
        try {
            $user = $request->user();

            // Cek password lama
            if (!Hash::check($request->old_password, $user->password)) {
                return Api::response(
                    null,
                    'Password lama salah',
                    Response::HTTP_FORBIDDEN
                );
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            DB::commit();
            return Api::response(
                null,
                'Berhasil mengubah password',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal mengubah password: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function getDetailCabang($id)
    {
        try {
            $data = $this->cabangInterface->getDetailCabang($id); // ambil detail cabang

            // kembalikan response dengan dibungkus resource agar datanya lebih sesuai
            return Api::response(new MainCabangResource($data), 'Berhasil mengambil detail cabang', Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    public function updateCabang(CabangRequest $request, $id)
    {
        $validated = $request->validated(); // validasi request user
        DB::beginTransaction();
        try {

            $data = $this->handler->handleUpdate($validated, $id); // update data user memakai handler

            // commit jika tidak ada error dan kembalikan response yang dibungkus resource
            DB::commit();
            return Api::response(new KelolaCabangResource($data), 'Cabang berhasil diubah');
        } catch (\Throwable $th) {
            // rollback data jika ada error
            DB::rollBack();
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
    // membuat function getProfileDataUmumCabang
    public function profileAdminCabang(Request $request)
    {
        try {
            $user = $request->user();

            $data = $this->cabangInterface->getProfileDataAdminCabang($user);

            if (!$user) {
                return Api::response(
                    null,
                    'Data admin tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }



            return Api::response(
                AdminCabangProfileResource::make($data),
                'Berhasil mengambil data admin cabang',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal mengambil data admin cabang: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // update profile admin cabang
    public function updateProfileAdminCabang(UpdateAdminCabangProfileRequest $request)
    {
        try {

            $result = $this->profileCabangHandler->updateProfileAdminCabang($request);

            return Api::response(
                AdminCabangProfileResource::make($result),
                "Berhasil memperbarui profil admin cabang"
            );
        } catch (\Throwable $e) {
            // cek error duplicate nomer telepon
            if ($e->errorInfo[1] == 1062) {
                return Api::response(null, "Email atau Nomor HP telah digunakan", Response::HTTP_BAD_REQUEST);
            }

            return Api::response(
                null,
                "Gagal memperbarui profil admin cabang: " . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function isCompleteProfil()
    {
        try {
            $user    = auth('sanctum')->user();
            $cabang = $user->cabang;

            $status = [
                'is_profil_lengkap' => $cabang !== null
            ];

            return Api::response(
                $status,
                'Status berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}
