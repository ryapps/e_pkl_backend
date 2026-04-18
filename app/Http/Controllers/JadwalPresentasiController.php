<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use Illuminate\Support\Facades\DB;
use App\Services\PresentasiService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Handlers\PresentasiHandler;
use App\Http\Requests\FilterJadwalRequest;
use App\Http\Resources\PresentasiResource;
use App\Interfaces\JadwalPresentasiInterface;
use Illuminate\Foundation\Exceptions\Handler;
use App\Http\Handlers\JadwalPresentasiHandler;
use App\Http\Requests\JadwalPresentasiRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\CatatanPresentasiRequest;
use App\Http\Resources\JadwalPresentasiResource;
use App\Repositories\JadwalPresentasiRepository;
use App\Http\Requests\CreateJadwalPresentasiRequest;
use App\Http\Requests\MentorJadwalPresentasiRequest;
use App\Http\Requests\UpdateRiwayatPresentasiRequest;
use App\Http\Resources\CreateJadwalPresentasiResource;
use App\Http\Resources\DeleteJadwalPresentasiResource;
use App\Http\Resources\DetailJadwalPresentasiResource;
use Illuminate\Http\Request;

class JadwalPresentasiController extends Controller
{
    private PresentasiService $presentasiService;
    private JadwalPresentasiHandler $handler;
    private JadwalPresentasiRepository $jadwalPresentasiRepo;
    private JadwalPresentasiInterface $jadwalPresentasiInterface;

    public function __construct(PresentasiService $presentasiService, JadwalPresentasiHandler $handler, JadwalPresentasiRepository $jadwalPresentasiRepo, JadwalPresentasiInterface $jadwalPresentasiInterface)
    {
        $this->presentasiService = $presentasiService;
        $this->handler = $handler;
        $this->jadwalPresentasiRepo = $jadwalPresentasiRepo;
        $this->jadwalPresentasiInterface = $jadwalPresentasiInterface;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $filters = $request->only([
        //     'search',            
        //     'search_relations',  
        //     'sort_by',           
        //     'sort_direction',    
        //     'date_from',         
        //     'date_to',           
        // ]);
        try {
            $data = $this->jadwalPresentasiRepo->getAll($request->all());

            return Api::response(
                JadwalPresentasiResource::collection($data),
                'Jadwal Presentasi berhasil ditampilkan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal menampilkan jadwal presentasi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($jadwalPrenstasi)
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(JadwalPresentasiRequest $request)
    {
        // $pesertaId = auth()->user()->peserta->id;
        DB::beginTransaction();

        try {

            $data = $request->validated();

            $data['id_mentor'] = auth()->user()->mentor->id;

            $presentasi = $this->handler->createJadwalPresentasi($data);
            
            DB::commit();
            return Api::response(
                CreateJadwalPresentasiResource::make($presentasi),
                'Jadwal Presentasi berhasil dibuat',
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('JadwalPresentasiController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            
            return Api::response(
                null,
                'Gagal menyimpan jadwal presentasi: ' . $e->getMessage(),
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
            $data = $this->jadwalPresentasiRepo->find($id);

            if (!$data) {
                return Api::response(
                    null,
                    'Data Presentasi tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                DetailJadwalPresentasiResource::collection($data),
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
    public function edit($jadwal_Presentasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JadwalPresentasiRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $updated = $this->handler->updateJadwalPresentasi($id, $request->validated());
            DB::commit();
            if (!$updated) {
                return Api::response(
                    null,
                    'Jadwal presentasi tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                new CreateJadwalPresentasiResource($updated),
                'Jadwal Presentasi berhasil diperbarui',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal memperbarui jadwal presentasi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // public function updateStatus(MentorJadwalPresentasiRequest $request, string $id) 
    // {
    //     $jadwal = $this->handler
    //         ->updateStatusByMentor($id, $request->status);

    //     return Api::response(
    //         $jadwal,
    //         'Status jadwal berhasil diperbarui',
    //         Response::HTTP_OK
    //     );
    // }

    public function patchNote(CatatanPresentasiRequest $request, $id)
    {
        try {
            $jadwal = $this->presentasiService->catatanJadwalPresentasi(
                $id,
                $request->validated()
            );

            if (! $jadwal) {
                return Api::response(null, 'Jadwal tidak ditemukan', Response::HTTP_NOT_FOUND);
            }

            return Api::response(
                new JadwalPresentasiResource($jadwal),
                'Catatan berhasil diperbarui',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                ['error' => $e->getMessage()],
                'Terjadi kesalahan saat memperbarui catatan',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $delete = $this->jadwalPresentasiInterface->delete($id);

            return Api::response(
                $delete,
                'Jadwal presentasi berhasil dihapus',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal menghapus jadwal prentasi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function updateRiwayat(UpdateRiwayatPresentasiRequest $request, $id)
    {
        try {
            $presentasi = $this->presentasiService->updateRiwayat($request->validated(), $id);

            if (!$presentasi) {
                return Api::response(
                    null,
                    'Data presentasi tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            $nama = $presentasi->peserta->user->nama;

            $message = $presentasi->status == 1
                ? $nama . ' telah hadir presentasi'
                : $nama . ' tidak hadir presentasi';

            return Api::response(null, $message, Response::HTTP_OK);
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal update riwayat: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function filterJadwal(FilterJadwalRequest $request)
    {
        try {
            $view = strtolower($request->query('view', 'harian'));
            $tanggal = $request->query('tanggal', now()->toDateString());

            $data = $this->presentasiService->filterJadwal($view, $tanggal);

            return Api::response(
                JadwalPresentasiResource::collection($data),
                "Jadwal Presentasi ({$view}) berhasil ditampilkan",
                Response::HTTP_OK
            );
        } catch (\InvalidArgumentException $e) {
            return Api::response(
                null,
                $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal memfilter jadwal: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}