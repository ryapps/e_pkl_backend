<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Models\Presentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PresentasiService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Interfaces\PresentasiInterface;
use App\Http\Requests\PresentasiRequest;
use App\Http\Resources\PresentasiResource;
use App\Repositories\PresentasiRepository;
use App\Http\Handlers\JadwalPresentasiHandler;
use App\Http\Handlers\PresentasiHandler;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\JadwalPresentasiResource;
use App\Http\Requests\CreateJadwalPresentasiRequest;
use App\Http\Requests\UpdateStatusPresentasiRequest;
use App\Http\Resources\DetailJadwalPresentasiResource;
use Throwable;

class PresentasiController extends Controller
{
    private PresentasiService $presentasiService;
    private  PresentasiRepository $presentasiRepository;
    private  PresentasiInterface $presentasiInterface;
    private PresentasiHandler $presentasiHandler;
    public function __construct(PresentasiService $presentasiService, PresentasiRepository $presentasiRepository, PresentasiInterface $presentasiInterface, presentasiHandler $handler)
    {
        $this->presentasiService = $presentasiService;
        $this->presentasiRepository = $presentasiRepository;
        $this->presentasiInterface = $presentasiInterface;
        $this->presentasiHandler = $handler;
    }
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     return $this->presentasiService->getRiwayatPresentasi();
    // }
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->only([
            'search',  // kata kunci untuk projek, metode, lokasi
            'projek',        // array id kategoriProyek (dropdown route)
            'date_from',       // tanggal mulai presentasi
            'date_to',         // tanggal akhir presentasi
            'jam',             // jam presentasi
            'metode',          // metode presentasi
            'lokasi',          // lokasi / link zoom
            'status',          // dijadwal, selesai, tertunda, dibatalkan, all
            'sort_by',         // created_at / tanggal / kolom lain
            'sort_direction',  // asc / desc
            'tipe'             // optional: tipe jadwal
        ]);

        try {
            $data = $this->presentasiInterface->index($filters, $perPage);

            return Api::response(
                PresentasiResource::collection($data),
                'Berhasil mengambil data peserta perusahaan',
                Response::HTTP_OK,
                ['meta' => PaginateHelper::getPaginate($data)],
            );

        } catch (\Exception $e) {
            return Api::response(
                null, 
                $e->getMessage(), 
                Response::HTTP_BAD_REQUEST
            );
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
    public function store(PresentasiRequest $request)
    {
        DB::beginTransaction();

        try{
            $peserta = auth()->user()->peserta;

            $data = [
                'id_peserta' => $peserta->id,
                'id_jadwal_presentasi' => $request->id_jadwal_presentasi,
            ];

            $this->presentasiRepository->store($data);

            DB::commit();

            return Api::response(
                null,
                'Berhasil apply Presentasi',
                Response::HTTP_CREATED
            );
        } catch (Throwable $e) {
            
            DB::rollBack();

            return Api::response(
                null,
                $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }

    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $data = $this->presentasiInterface->find($id);
            if (!$data) {
                return Api::response(
                    null,
                    'Data Presentasi tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                DetailJadwalPresentasiResource::make($data),
                'Data Presentasi berhasil ditampilkan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan saat mengambil data presentasi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Presentasi $presentasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Presentasi $presentasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $delete = $this->presentasiInterface->delete($id);

            return Api::response(
                $delete,
                'Presentasi berhasil dihapus',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal menghapus prentasi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function getJadwalPresentasi()
    {
        return $this->presentasiService->getJadwalPresentasiPeserta();
    }

    public function setStatus(UpdateStatusPresentasiRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            $presentasi = $this->presentasiInterface->setStatus(
                $data['id_jadwal_presentasi'],
                $data['id_peserta'],
                $data['status']
            );

            DB::commit();

            return Api::response(
                data: $presentasi,
                message: 'Status berhasil disimpan'
            );

        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                ': ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

        public function getJadwalForPeserta()
        {
            try {
            $peserta = auth()->user()->peserta;

            $jadwal = $this->presentasiHandler->getJadwalForPeserta($peserta->id);

            return response()->json([
                'meta' => [
                    'code' => 200,
                    'status' => 'success',
                    'message' => 'Data jadwal mentor berhasil diambil'
                ],
                'data' => JadwalPresentasiResource::collection($jadwal)
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'meta' => [
                    'code' => 500,
                    'status' => 'error',
                    'message' => $e->getMessage()
                ],
                'data' => null
            ], 500);
        }
    }
}