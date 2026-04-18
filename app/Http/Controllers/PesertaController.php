<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Models\Peserta;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Services\PesertaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Interfaces\JurnalInterface;
use Illuminate\Support\Facades\Log;
use App\Http\Handlers\RevisiHandler;
use App\Http\Resources\FotoResource;
use App\Interfaces\PesertaInterface;
use Illuminate\Support\Facades\Auth;
use App\Http\Handlers\PesertaHandler;
use App\Http\Requests\PesertaRequest;
use App\Http\Resources\ApplyLowongan;
use App\Services\RekapPesertaService;
use App\Http\Resources\JurnalResource;
use App\Repositories\JurnalRepository;
use App\Repositories\MagangRepository;
use App\Http\Resources\PesertaResource;
use App\Repositories\PesertaRepository;
use App\Http\Requests\EditDivisiRequest;
use App\Http\Requests\ProgressAksiRequest;
use App\Http\Handlers\FormatTanggalHandler;
use App\Http\Resources\PesertaCabangResource;
use App\Http\Resources\PesertaDetailResource;
use App\Http\Resources\PesertaJurnalResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\UpdateFotoProfileRequest;
use App\Http\Resources\PesertaByDivisiResource;
use App\Http\Resources\PesertabyMentorResource;
use App\Http\Resources\ProgressPesertaResource;
use App\Http\Requests\TotalJurnalPeriodeRequest;
use App\Http\Requests\UpdateDivisiMentorRequest;
use App\Http\Resources\PesertaKehadiranResource;
use App\Http\Resources\PesertaPerusahaanResource;
use App\Http\Resources\UpdateDivisiMentorResource;
use App\Http\Resources\JurnalByDetailPesertaCabang;
use App\Http\Resources\PesertaDetailByCabangResource;
use App\Http\Resources\PesertaPerusahaanDetailResouce;
use App\Http\Resources\JurnalByDetailPesertaPerusahaan;
use App\Http\Resources\DetailJurnalPesertaCabangResource;
use App\Http\Resources\DetailJurnalPesertaPerusahaanResource;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private PesertaService $pesertaService;
    private RekapPesertaService $rekapPesertaService;
    private PesertaInterface $pesertaInterface;
    private FormatTanggalHandler $formatTanggalHandler;
    private MagangRepository $magangRepository;
    private PesertaHandler $pesertaHandler;
    private JurnalRepository $jurnalRepository;
    private PesertaRepository $pesertaRepository;


    // PILIH YANG INI (yang lebih lengkap)

    public function __construct(PesertaRepository $pesertaRepository, PesertaService $pesertaService, RekapPesertaService $rekapPesertaService, PesertaInterface $pesertaInterface, FormatTanggalHandler $formatTanggalHandler, PesertaHandler $pesertaHandler, MagangRepository $magangRepository, JurnalRepository $jurnalRepository)
    {
        $this->pesertaService = $pesertaService;
        $this->rekapPesertaService = $rekapPesertaService;
        $this->pesertaInterface = $pesertaInterface;
        $this->pesertaHandler = $pesertaHandler;
        $this->formatTanggalHandler = $formatTanggalHandler;
        $this->magangRepository = $magangRepository;
        $this->jurnalRepository = $jurnalRepository;
        $this->pesertaRepository = $pesertaRepository;
    }

    public function index()
    {
        try {
            $peserta = $this->pesertaService->getPeserta();

            if (! $peserta || $peserta->isEmpty()) {
                return Api::response(
                    null,
                    'Peserta tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                PesertaDetailResource::collection($peserta),
                'Berhasil mengambil data peserta',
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

    public function StatistikPeserta()
    {
        try {
            $data = $this->magangRepository->statistikPeserta();
            return Api::response($data, 'Data rekap kehadiran berhasil diambil');
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function isApplyLowongan()
    {
        try {
            $dataMagang = Auth::user()->peserta->magang ?? null;
            if ($dataMagang === null) {
                return Api::response(
                    false,
                    'Peserta belum Apply Lowongan',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                ApplyLowongan::collection($dataMagang),
                'Peserta telah Apply Lowongan',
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

    public function isMagang()
    {
        try {
            if (! Auth::user()->id_cabang_aktif) {
                return Api::response(
                    false,
                    'Peserta belum terdaftar magang',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                true,
                'Peserta telah terdaftar magang',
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

    public function isCompleteProfil()
    {
        try {
            $user    = auth('sanctum')->user();
            $peserta = $user->peserta;

            $status = [
                'is_profil_lengkap' => $peserta !== null,
                'is_magang'         => $user->id_cabang_aktif !== null,
                'is_apply_lowongan' => $peserta && $peserta->magangTerbaru !== null,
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

    // MENTOR
    public function showByProgress()
    {
        try {
            $data = $this->pesertaService->getPesertaByProgress();

            if (! $data) {
                return Api::response(
                    null,
                    'Mentor tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                PesertabyMentorResource::collection($data),
                'Data peserta berhasil diambil',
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

    public function showByProgressPaginated(Request $request)
    {
        try {
            $offset = (int) $request->get('offset', 0);
            $limit  = (int) $request->get('limit', 10);

            $result = $this->pesertaService->getPesertaByProgressPaginated($offset, $limit);

            return Api::response(
                $result,
                'Data peserta by progress berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal mengambil data peserta by progress: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function showDetailProgress($id)
    {
        try {
            $data = $this->pesertaService->getDetailProgressByMentor($id);

            if (! $data) {
                return Api::response(
                    null,
                    'Peserta atau Mentor tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                ProgressPesertaResource::make($data),
                'Detail progress peserta berhasil diambil',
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

    public function markDoneRoute($idPeserta, Request $request)
    {
        try {
            $idKategoriProyek = $request->$request->input('key', 'default')('id_kategori_proyek');

            $result = $this->pesertaService->markDoneRoute($idPeserta, $idKategoriProyek);

            if (isset($result['ok']) && $result['ok'] === false) {
                return Api::response(
                    null,
                    'Peserta atau divisi tidak valid',
                    Response::HTTP_NOT_FOUND
                );
            }

            $nextKategori = $result['next_kategori'] ?? null;
            $message      = 'Berhasil menandai route selesai' . ($nextKategori ? ' dan memulai kategori berikutnya' : '');

            return Api::response(
                null,
                $message,
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
    // getProfileIdByPesertaId
    public function getProfileByPesertaId($idPeserta, Request $request): JsonResponse
    {
        try {
            $result = $this->pesertaHandler->getProfileByPesertaId(
                $idPeserta,
                $request->only(['sort_by', 'sort_direction'])
            );

            if (!$result) {
                return Api::response(null, 'Profil tidak ditemukan.', 404);
            }

            return Api::response(
                [
                    'peserta' => $result['peserta'],
                    'jurnal'  => $result['jurnal'],
                ],
                'Berhasil mengambil data',
                200,
                PaginateHelper::getPaginate($result['paginate'])
            );

        } catch (\Throwable $e) {
            return Api::response(null, 'Terjadi kesalahan: ' . $e->getMessage(), 400);
        }
    }
    // END MENTOR

    // perusahaan & admin

    public function getJurnalPeserta()
    {
        try {
            $data = $this->pesertaService->getJurnalPesertaByCabang();

            if (! $data || $data->isEmpty()) {
                return Api::response(
                    null,
                    'Jurnal peserta tidak ditemukan untuk cabang ini',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                PesertaJurnalResource::collection($data),
                'Peserta Fetched Successfully',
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

    public function totalJurnalPeriode(TotalJurnalPeriodeRequest $request)
    {
        try {
            $validated = $request->validated();

            $jurnal = $this->pesertaService->getJurnalByPeriode(
                $validated['id_peserta'],
                $validated['start_date'],
                $validated['end_date']
            );

            return Api::response(
                [
                    'total_jurnal' => $jurnal->count(),
                    'periode'      => [
                        'start' => $validated['start_date'],
                        'end'   => $validated['end_date'],
                    ],
                    'items'        => JurnalResource::collection($jurnal),
                ],
                'Jurnal berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            Log::error('Gagal ambil total jurnal: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(
                null,
                'Terjadi kesalahan pada server',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function showByCabang()
    {
        try {
            $data = $this->pesertaService->getPesertaByCabang();

            if (! $data || $data->isEmpty()) {
                return Api::response(
                    null,
                    'Peserta tidak ditemukan di cabang ini',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                PesertaResource::collection($data),
                'Peserta Fetched Successfully',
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
    public function showByDivisi($id)
    {
        try {
            $data = $this->pesertaInterface->getByDivisi($id);

            if (! $data || $data->isEmpty()) {
                return Api::response(
                    null,
                    'Peserta pada divisi ini tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                PesertaByDivisiResource::collection($data),
                'Peserta sesuai divisi berhasil ditampilkan',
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
    public function getKehadiranPesertabyCabang()
    {
        try {
            $data = $this->pesertaService->getKehadiranPesertaByCabang();

            if (! $data || $data->isEmpty()) {
                return Api::response(
                    null,
                    'Data kehadiran peserta tidak ditemukan untuk cabang ini',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                PesertaKehadiranResource::collection($data),
                'Peserta Fetched Successfully',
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
    // END PERUSAHAAN & ADMIN


    // ========================= PROFILE PESERTA =========================

    public function store(PesertaRequest $request): JsonResponse
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $peserta = $this->pesertaHandler->handleCreate($data);

            DB::commit();
            return Api::response(
                PesertaResource::make($peserta),
                'Peserta berhasil melengkapi profil',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal menyimpan profil peserta: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function update(PesertaRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = auth()->user();
        DB::beginTransaction();
        try {
            $peserta = $this->pesertaHandler->handleUpdate($user->peserta->id, $data);

            DB::commit();
            return Api::response(
                PesertaResource::make($peserta),
                'Peserta berhasil memperbarui profil',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal memperbarui profil peserta: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function updateFoto(UpdateFotoProfileRequest $request, $id): JsonResponse
    {
        try {
            $peserta = $this->pesertaService->updateFotoProfil($request->file('profile'), $id);

            return Api::response(
                PesertaResource::make($peserta),
                'Foto profil berhasil diperbarui',
                Response::HTTP_OK
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tangkap validasi jika ingin custom response
            return Api::response(
                null,
                'Validasi gagal: ' . $e->getMessage(),
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal memperbarui foto profil: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function show()
    {
        $user = Auth::user()->peserta->id;
        // $pesertaId = $user->peserta?->id;
        try {

            $data  = $this->pesertaHandler->getDetailPeserta($user);

            return Api::response(
                PesertaResource::make($data),
                'Data Peserta Berhasil Ditampilkan',
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Error: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->pesertaService->deletePeserta($id);

            if (! $deleted) {
                return Api::response(null, 'Peserta tidak ditemukan', Response::HTTP_NOT_FOUND);
            }

            return Api::response(null, 'Peserta Deleted Successfully', Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(null, 'Terjadi kesalahan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }



    // ========================= ROUTE PESERTA =========================
    public function getDivisiRoute(): JsonResponse
    {
        try {
            $data = $this->pesertaService->getDivisiRoute();
            return Api::response($data, 'Data peserta berhasil diambil', Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(null, 'Gagal mengambil data peserta: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function getDetailRoute($id): JsonResponse
{
    try {
        $peserta = $this->pesertaInterface->getRouteById($id);
        return Api::response(
            new PesertaResource($peserta), 
            'Data peserta berhasil diambil', 
            Response::HTTP_OK
        );
    } catch (\Throwable $th) {
        return Api::response(
            null, 
            'Gagal mengambil data peserta: ' . $th->getMessage(), 
            Response::HTTP_BAD_REQUEST
        );
    }
}

    public function jurnalByPeriode(TotalJurnalPeriodeRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $jurnal = $this->pesertaService->getJurnalByPeriode(
                $validated['id_peserta'],
                $validated['start_date'],
                $validated['end_date']
            );

            return Api::response(
                JurnalResource::collection($jurnal),
                'Jurnal peserta berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            Log::error('Gagal ambil jurnal by periode: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return Api::response(null, 'Terjadi kesalahan pada server', Response::HTTP_BAD_REQUEST);
        }
    }

    public function daftarPeserta(Request $request)
{
    try {
        $filters = array_filter($request->only([
            'search',
            'status_progress',
            'date_from',
            'date_to',
            'sort_by',
            'sort_direction'
        ]), function($value) {
            return $value !== null && $value !== '';
        });

        $perPage = $request->get('per_page', 10);
        $paginator = $this->pesertaRepository->getAllWithFilterPaginated($filters, $perPage);

        return Api::response(
            PesertaResource::collection($paginator->getCollection()),
            'Berhasil mengambil data Peserta',
            Response::HTTP_OK,
            PaginateHelper::getPaginate($paginator)
        );
        
    } catch (\Throwable $e) {
        Log::error('PesertaController@daftarPeserta error: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
        ]);
        
        return Api::response(
            null,
            'Gagal Mengambil Data Peserta: ' . $e->getMessage(),
            Response::HTTP_BAD_REQUEST
        );
    }
}



    // UPDATE DIVISI & MENTOR PESERTA
    public function updateDivisiMentor(UpdateDivisiMentorRequest $request, $id)
    {
        DB::beginTransaction();
        try {

        // panggil handler untuk update divisi & mentor
        $peserta = $this->pesertaHandler->updateDivisiMentorHandler($id, $request->validated());
        
            DB::commit();
        return Api::response(
            new UpdateDivisiMentorResource($peserta),   
            'Berhasil update divisi dan mentor',
            Response::HTTP_OK
    );

            // catch error
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, $th->getMessage(), 400);
        }
    }
    
    public function getRevisiByPesertaId($id, RevisiHandler $handler)
    {
        try {
            // pakai UUID langsung
            $data = $handler->getRevisiPeserta($id);
            return Api::response($data, 'Revisi peserta berhasil diambil', Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(null, 'Terjadi kesalahan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }


    public function getRekapPeserta(): JsonResponse
{
    DB::beginTransaction();
    try {
        $rekap = $this->rekapPesertaService->simpanRekap();

        if (!$rekap) {
            DB::rollBack();
            return Api::response(
                null,
                'Rekap peserta tidak ditemukan',
                Response::HTTP_NOT_FOUND
            );
        }

        DB::commit(); // commit jika berhasil
        return Api::response(
            $rekap,
            'Rekap peserta berhasil diambil',
            Response::HTTP_OK
        );

    } catch (\Throwable $th) {
        DB::rollBack(); // rollback jika error
        return Api::response(
            null,
            'Terjadi kesalahan: ' . $th->getMessage(),
            Response::HTTP_BAD_REQUEST
        );
    }
}


    //mengambil data peserta magang di perusahaan
    public function getPesertaByPerusahaanUser(Request $request)
    {
        try {
            // $perPage = $request->get('per_page', 10);

            // $filters = $request->all();

            $result = $this->pesertaHandler->getPesertaPerusahaan(
                $request->all(),
                $request->get('per_page', 20)
            );

            return Api::response(
                PesertaPerusahaanResource::collection($result),
                'Berhasil mengambil data peserta perusahaan',
                Response::HTTP_OK,
                ['meta' => PaginateHelper::getPaginate($result)]
            );
        } catch (\Throwable $e) {

            return Api::response(
                null,
                'Gagal mengambil data peserta perusahaan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    //Mengambil detail data peserta magang di perusahaan
    public function getDetailPesertaByPerusahaan($idPeserta)
    {
        try {
            $peserta = $this->pesertaInterface->getDetailPesertaByPerusahaan($idPeserta);

            $magang = $peserta->magang->first();

            $periode = $this->formatTanggalHandler->formatTanggalRange(
                $magang->mulai,
                $magang->selesai
            );

            $riwayatJurnal = $peserta->jurnal()
                ->orderBy('tanggal', 'desc')
                ->paginate(7);

            return Api::response(
                [
                    'detail_peserta' => new PesertaPerusahaanDetailResouce($peserta, $periode),
                    'riwayat_pengisian_jurnal' => new JurnalByDetailPesertaPerusahaan($riwayatJurnal),
                ],
                'Berhasil mengambil detail peserta perusahaan',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($riwayatJurnal),
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil detail peserta perusahaan: ' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    public function getDetailJurnalPeserta(string $idJurnal)
    {
        try {
            $jurnal = $this->pesertaInterface->findById($idJurnal);

            return response()->json([
                'meta' => [
                    'code' => Response::HTTP_OK,
                    'status' => 'success',
                    'message' => 'Berhasil mengambil detail jurnal',
                ],
                'data' => new DetailJurnalPesertaPerusahaanResource($jurnal),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'meta' => [
                    'code' => Response::HTTP_NOT_FOUND,
                    'status' => 'error',
                    'message' => 'Jurnal tidak ditemukan',
                ],
                'data' => null,
            ], Response::HTTP_NOT_FOUND);
        }
    } 

    // ROUTE CABANG
    // Menampilkan semua peserta magang berdasarkan cabang
    public function getAllPesertaByCabang(Request $request)
    {
        try {
            $idCabang = $request->user()->id_cabang_aktif;
            $perPage = $request->get('per_page', 13);

            $filters = $request->only([
                'search',         // kata kunci search
                'status_magang',  // aktif / alumni
                'sort_by',        // kolom untuk sorting
                'sort_direction', // asc / desc
                'date_from',   // filter date range
                'date_to',   // filter date range
            ]);

            $data = $this->pesertaInterface->getPesertaByCabang($idCabang, $filters, $perPage);
            return Api::response(
                PesertaCabangResource::collection($data),
                'Berhasil mengambil data peserta cabang',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($data)

            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil data peserta cabang:' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    // menampilkan detail peserta magang cabang
    public function getDetailPesertaByCabang($idPeserta)
    {
        try {
            $peserta = $this->pesertaInterface->getDetailPesertaByCabang($idPeserta);

            $magang = $peserta->magang->first();

            $periode = $this->formatTanggalHandler->formatTanggalRange(
                $magang->mulai ?? null,
                $magang->selesai ?? null
            );

            $riwayatJurnal = $peserta->jurnal()
                ->orderBy('tanggal', 'desc')
                ->paginate(7);

            return Api::response(
                [
                    'detail_peserta' => new PesertaDetailByCabangResource($peserta, $periode),
                    'riwayat_pengisian_jurnal' => new JurnalByDetailPesertaCabang($riwayatJurnal),
                ],
                'Berhasil mengambil detail peserta cabang',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($riwayatJurnal),
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil detail peserta cabang: ' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    public function getDetailJurnalPesertaCabang(string $idJurnal)
    {
        try {
            $jurnal = $this->pesertaInterface->findById($idJurnal);

           return Api::response(
            new DetailJurnalPesertaCabangResource($jurnal),
            'Berhasil menampilkan detail jurnal',
            Response::HTTP_OK
           );
        } catch (\Exception $e) {
           return Api::response(
            null,
            'Gagal menampilkan detail jurnal',
            Response::HTTP_NOT_FOUND
           );
        }
    }


    // END ROUTE CABANG
}