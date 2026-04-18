<?php

namespace App\Http\Controllers;

use Throwable;
use Carbon\Carbon;
use App\Helpers\Api;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Interfaces\UserInterface;
use App\Helpers\MonthFilterHelper;
use Illuminate\Support\Facades\DB;
use App\Services\PerusahaanService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Interfaces\PerusahaanInterface;
use App\Http\Handlers\PerusahaanHandler;
use App\Http\Requests\PerusahaanRequest;
use App\Services\RekapPerusahaanService;
use App\Http\Resources\CabangListResource;
use App\Http\Resources\PerusahaanResource;
use App\Repositories\PerusahaanRepository;
use App\Http\Resources\RekapCabangResource;
use App\Http\Resources\TotalCabangResource;
use App\Http\Handlers\PerusahaanCabangHandler;
use App\Http\Handlers\StatistikCompanyHandler;
use App\Http\Requests\StatusPerusahaanRequest;
use App\Http\Resources\PerusahaanListResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\RekapPerusahaanResource;
use App\Http\Resources\StatistikCabangResource;
use App\Http\Requests\UpdateProfileAdminRequest;
use App\Http\Resources\DaftarPerusahaanResource;
use App\Http\Resources\DetailPerusahaanResource;
use App\Http\Resources\PerusahaanDetailResource;
use App\Http\Handlers\PerusahaanStatistikHandler;
use App\Http\Resources\StatistikKehadiranResource;
use App\Http\Resources\PerusahaanStatistikResource;
use App\Http\Resources\AdminPerusahaanUpdateResource;
use App\Http\Resources\PerusahaanAdminProfilResource;
use App\Http\Resources\StatistikPesertaMagangResource;

class PerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    private PerusahaanService $perusahaanService;
    private RekapPerusahaanService $rekapPerusahaanService;
    private PerusahaanInterface $PerusahaanInterface;
    private PerusahaanHandler $perusahaanHandler;
    private PerusahaanRepository $perusahaanRepository;
    private UserInterface $userRepository;


    public function __construct(
        PerusahaanService $perusahaanService,
        RekapPerusahaanService $rekapPerusahaanService,
        PerusahaanInterface $PerusahaanInterface,
        PerusahaanHandler $perusahaanHandler,
        PerusahaanRepository $perusahaanRepository,
        UserInterface $userRepository,
    ) {
        $this->perusahaanService = $perusahaanService;
        $this->rekapPerusahaanService = $rekapPerusahaanService;
        $this->PerusahaanInterface = $PerusahaanInterface;
        $this->perusahaanHandler = $perusahaanHandler;
        $this->perusahaanRepository = $perusahaanRepository;
        $this->userRepository = $userRepository;
    }
    // public function getTotalCabang()
    // {
    //     try {
    //         $data = $this->perusahaanRepository->getAllRekap();
    //         return Api::response(TotalCabangResource::collection($data), 'Data status otomatis berhasil diambil');
    //     } catch (\Exception $e) {
    //         return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
    //     }
    // }

    public function index(Request $request) //tampilkan data perusahaan
    {
        try {
            $perusahaan = $this->PerusahaanInterface->getAll();
            
            return Api::response(
                PerusahaanResource::collection($perusahaan),
                'Berhasil mengambil data perusahaan',
                Response::HTTP_OK
            );
        } catch (Throwable $th) {
            return Api::response(
                null,
                'Gagal mengambil data perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function downloadImage($folder, $file, $year, $month, $filename) //download image berdasarkan format storage
    {
        try {
            return $this->perusahaanHandler->downloadImage($folder, $file, $year, $month, $filename);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PerusahaanRequest $request) //buat perusahaan
    {
        $payload = $request->validated();
        DB::beginTransaction();

        try {
            $data = $this->perusahaanHandler->simpanDataDiri($payload, false);

            DB::commit();

            return Api::response(
                new PerusahaanResource($data),
                'Perusahaan berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (Throwable $th) {

            DB::rollBack();
            return Api::response(
                null,
                'Gagal menyimpan profil perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Display the specified resource.
     */
    //show data perusahaan
    public function show()
    {
        try {
            $perusahaan = $this->perusahaanRepository->showPerusahaan();

            if (!$perusahaan) {
                return Api::response(
                    null,
                    'Perusahaan tidak ditemukan.',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                new PerusahaanResource($perusahaan),
                'Berhasil mengambil data perusahaan',
                Response::HTTP_OK
            );
        } catch (Throwable $th) {
            return Api::response(
                null,
                'Gagal mengambil data perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        return $this->perusahaanService->getPerusahaanByAuth();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PerusahaanRequest $request) //update perusahaan
    {
        $payload = $request->validated();
        DB::beginTransaction();

        try {
            $data = $this->perusahaanHandler->simpanDataDiri($payload, true); //logika true maka update

            DB::commit();

            return Api::response(
                new PerusahaanResource($data),
                'Perusahaan berhasil diupdate',
                Response::HTTP_OK
            );
        } catch (Throwable $th) {

            DB::rollBack();
            return Api::response(
                null,
                'Gagal mengupdate profil perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Fungsi untuk menampilkan status profil
    public function hasProfilPerusahaan()
    {
        try {
            $user = auth('sanctum')->user();
            $perusahaan = $user->perusahaan;

            $status = [
                'has_profil_perusahaan' => $perusahaan !== null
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


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        return $this->perusahaanService->deletePerusahaan($id);
    }

    // update profil admin perusahaan
    public function updateProfileAdmin(UpdateProfileAdminRequest $request)
    {
        $admin = $request->validated();
        DB::beginTransaction();

        try {
            $data = $this->perusahaanHandler->updateProfileAdmin($admin);

            DB::commit();

            return Api::response(
                new AdminPerusahaanUpdateResource($data),
                'Profil admin perusahaan berhasil diperbarui.',
                Response::HTTP_OK
            );
        } catch (Throwable $th) {

            DB::rollBack();

            return Api::response(
                null,
                'Gagal mengupdate profil perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function getRekap()
    {
        // $id = auth()->user()->perusahaan->id;
        return $this->rekapPerusahaanService->getRekap();
    }

    public function getRekapAbsensi($id_cabang)
    {
        return $this->rekapPerusahaanService->getRekapAbsensi($id_cabang);
    }

    public function getRekapPeserta($id_cabang)
    {
        return $this->rekapPerusahaanService->getPesertaCabang($id_cabang);
    }

    public function getRekapJurnal($id_cabang)
    {
        return $this->rekapPerusahaanService->getJurnalCabang($id_cabang);
    }

    public function getRekapPendaftar($id_cabang)
    {
        return $this->rekapPerusahaanService->getRekapPendaftar($id_cabang);
    }

    public function getMitra()
    {
        return $this->perusahaanService->getMitra();
    }

    public function showMitra($id)
    {
        return $this->perusahaanService->showMitra($id);
    }

    //Superadmin
    public function list()
    {
        try {
            $data = $this->PerusahaanInterface->getPerusahaanWithCounts();

            if ($data->isEmpty()) {
                return Api::response(
                    [],
                    'Tidak ada data perusahaan',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                PerusahaanListResource::collection($data),
                'Berhasil mengambil data perusahaan (ringkas)',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal mengambil data perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Pencarian perusahaan
    public function search(Request $request)
    {
        try {
            $data = $this->PerusahaanInterface->searchAndFilter(
                $request->query('nama'),
                $request->query('lokasi')
            );

            if ($data->isEmpty()) {
                return Api::response(
                    [],
                    'Tidak ada perusahaan yang sesuai kriteria',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                PerusahaanListResource::collection($data),
                'Berhasil mencari dan filter perusahaan',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal mencari perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Pagination perusahaan
    public function paginated(Request $request)
    {
        try {
            $perPage = $request->query('per_page', 10);
            $data = $this->PerusahaanInterface->paginate($perPage);

            if ($data->isEmpty()) {
                return Api::response(
                    [],
                    'Tidak ada data perusahaan untuk halaman ini',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                PerusahaanListResource::collection($data),
                'Berhasil mengambil data perusahaan dengan pagination',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal mengambil data perusahaan: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function dashboardStatistik(StatistikCompanyHandler $handler, $id)
    {
        try {
            $data = $handler->getDashboard($id);
            return Api::response(
                new PerusahaanStatistikResource($data),
                'Berhasil mengambil dashboard',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // paginated list cabang
    public function cabangPaginated(Request $request, $id)
    {
        try {
            $perPage = $request->query('per_page', 10);
            $data = $this->PerusahaanInterface->getCabangByPerusahaanPaginated($id, $perPage);

            if (!$data->isEmpty()) {
                return Api::response(
                    [],
                    'Tidak ada data cabang untuk halaman ini',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                CabangListResource::collection($data),
                'Berhasil mengambil data cabang dengan pagination',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal mengambil data cabang: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
    // Ubah Status Perusahaan
    public function changeStatus(Request $request, $id)
    {
        try {
            // ambil status dari request dan ubah status perusahaan
            $status = $request->boolean('is_active');
            $data = $this->PerusahaanInterface->changeStatus($id, $status); // mengubah status perusahaan
            return Api::response(
                $data,
                'Berhasil mengubah status perusahaan',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(null, 'Gagal mengubah status perusahaan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // menampilkan profil admin perusahaan
    public function getProfileAdmin()
    {
        try {
            $profile = $this->userRepository->getUser();

            if (!$profile) {
                return Api::response(
                    null,
                    'Profile tidak ditemukan.',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                new PerusahaanAdminProfilResource($profile),
                'Berhasil mengambil data profil.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Terjadi kesalahan' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Fungsi untuk tampilin daftar perusahaan
    public function getAllPerusahan(Request $request)
    {
        try {
            $filters = $request->only([
                'search',
                'is_active',
                'sort_by',
                'sort_direction',
                'date_from',
                'date_to', 
            ]);
            $perPage = $request->get('per_page', 10);
            $data = $this->perusahaanRepository->getPerusahaanWithCounts($filters, $perPage);
            return Api::response(
                DaftarPerusahaanResource::collection($data),
                'Berhasil mengambil daftar perusahaan. ',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($data)
            );
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
    
    public function isCompleteProfil()
    {
        try {
            $user    = auth('sanctum')->user();
            $perusahaan = $user->perusahaan;

            $status = [
                'is_profil_lengkap' => $perusahaan !== null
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
