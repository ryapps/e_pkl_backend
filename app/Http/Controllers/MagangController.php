<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Resources\ApplyMagangResource;
use App\Models\Magang;
use App\Helpers\PaginateHelper;
use App\Services\MagangService;
use Illuminate\Support\Facades\DB;
use App\Interfaces\MagangInterface;
use Illuminate\Support\Facades\Log;
use App\Http\Handlers\MagangHandler;
use App\Http\Requests\MagangRequest;
use App\Http\Resources\MagangResource;
use App\Http\Requests\SetMentorRequest;
use App\Http\Requests\EditDivisiRequest;
use App\Http\Requests\ApprovalMagangRequest;
use App\Http\Resources\MagangDetailResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\ApproveManyMagangRequest;

class MagangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private MagangInterface $magangRepository;
    private MagangService $magangService;
    private MagangHandler $magangHandler;
    
    public function __construct(MagangService $magangService, MagangHandler $magangHandler,MagangInterface $magangRepository)
    {
        $this->magangService = $magangService;
        $this->magangHandler = $magangHandler;
        $this->magangRepository = $magangRepository;
    }
    public function index()
    {
        try {
            $data = $this->magangService->getAllPesertaMagang();

            return Api::response(
                MagangResource::collection($data),
                'Berhasil mendapatkan data peserta magang',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            Log::error('Error getAllPesertaMagang: ' . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan saat mengambil data peserta magang',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function setMentor($idMentor, SetMentorRequest $request)
    {
        try {
            $result = $this->magangService->setMentor($idMentor, $request->pesertas);

            switch ($result['status']) {
                case 'mentor_not_found':
                    return Api::response(null, 'Mentor tidak ditemukan di cabang ini', Response::HTTP_NOT_FOUND);

                case 'no_kategori':
                    return Api::response(null, 'Divisi tidak memiliki kategori proyek', Response::HTTP_BAD_REQUEST);

                case 'invalid_pesertas':
                    return Api::response(
                        ['invalid_pesertas' => $result['invalid_pesertas']],
                        'Beberapa peserta tidak valid atau divisinya berbeda',
                        Response::HTTP_UNPROCESSABLE_ENTITY
                    );

                case 'success':
                    return Api::response(null, 'Mentor berhasil diatur & route awal diset untuk semua peserta', Response::HTTP_OK);

                default:
                    return Api::response(null, 'Terjadi kesalahan yang tidak diketahui', Response::HTTP_BAD_REQUEST);
            }
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MagangRequest $request)
    {
        $user = auth('sanctum')->user();

        try {
            $result = $this->magangService->applyMagang($request->validated());
            $magang = $result['magang'];
            $dataMagang = $result['dataMagang'];

            // Logging success
            Log::info("User {$user->id} berhasil mengajukan magang di lowongan {$magang->id_lowongan}");

            // Kirim notifikasi/email
            $this->magangService->sendRegistrationSuccess($user, $dataMagang);

            return Api::response(
                MagangDetailResource::make($magang),
                'Berhasil mengajukan magang',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            $code = $e->getCode() ?: Response::HTTP_BAD_REQUEST;

            // Logging error
            if (!in_array($e->getCode(), [403])) {
                Log::error("Terjadi kesalahan saat mengajukan magang oleh user {$user->id}: " . $e->getMessage());
            } else {
                Log::warning("User {$user->id} gagal apply magang: " . $e->getMessage());
            }

            switch ($e->getMessage()) {
                case 'DATA_DIRI_TIDAK_LENGKAP':
                    return Api::response(null, 'Silahkan lengkapi data diri terlebih dahulu', $code);

                case 'LOWONGAN_BELUM_DIBUKA':
                    return Api::response(null, 'Lowongan ini belum dibuka, silakan cari lowongan lain yang tersedia', $code);

                case 'KUOTA_PENUH':
                    return Api::response(null, 'Kuota lowongaan ini sudah penuh, silakan cari lowongan lain yang tersedia', $code);

                 case 'MENUNGGU':
                     return Api::response(null, 'Pengajuan magang Anda pada lowongan ini sedang menunggu proses verifikasi. Mohon menunggu hingga proses selesai.', $code);
                
                case 'DITOLAK':
                    return Api::response(null, 'Pengajuan magang Anda pada perusahaan ini telah ditolak. Silakan melamar pada lowongan lain yang tersedia.', $code);

                case 'DITERIMA':
                    return Api::response(null, 'Anda sudah diterima pada magang ini dan tidak dapat melakukan pendaftaran kembali.', $code);

                 case 'LOWONGAN_SUDAH_EXPIRED':
                    return Api::response(null, 'Lowongan ini sudah expired, silakan cari lowongan lain yang tersedia', $code);
                
                case 'LOWONGAN_SUDAH_DITUTUP':
                    return Api::response(null, 'Lowongan ini sudah ditutup, silakan cari lowongan lain yang tersedia', $code);

                default:
                    return Api::response(
                        null,
                        $e->getMessage(), // sementara tampilkan pesan asli
                        Response::HTTP_BAD_REQUEST
                    );
            }
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($magang)
    {
        try {
            $data = $this->magangService->getMagangbyId($magang);

            if (!$data) {
                return Api::response(
                    null,
                    'Data magang tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                new MagangDetailResource($data),
                'Berhasil mendapatkan data magang',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            Log::error('Error getMagangbyId: ' . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan saat mengambil detail magang',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function approveMany(ApproveManyMagangRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            $results = $this->magangHandler->approveMany(
                $validated['ids'],
                $validated['status']);

                DB::commit();
            return Api::response(
                $results,
                'Batch approval selesai',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error approveMany: ' . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan saat memproses batch approval',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ApprovalMagangRequest $request, string $id)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            $result = $this->magangHandler->approvalMagang($id, $validated);

            DB::commit();
            return Api::response(
                MagangResource::make($result['magang']),
                $result['message'],
                Response::HTTP_OK
            );
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        } catch (\RuntimeException $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            return Api::response(null, 'Terjadi kesalahan, silakan coba lagi:'.$e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }


    public function editDivisi(EditDivisiRequest $request, string $id)
    {
        try {
            $this->magangService->editDivisi($id, $request->validated());

            return Api::response(
                null,
                'Divisi dan Mentor Peserta berhasil diperbarui',
                Response::HTTP_OK
            );
        } catch (\RuntimeException $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            Log::error('Error editDivisi: ' . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan saat update divisi',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function destroy(Magang $magang)
    {
        //
    }

    public function listHistoryMagang()
    {
        try {
            $data = $this->magangRepository->getAllByPeserta();

            return Api::response(
                ApplyMagangResource::collection($data),
                'Berhasil mendapatkan riwayat magang peserta',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($data)
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan : ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}
