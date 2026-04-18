<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use App\Services\RevisiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PiketResource;
use App\Interfaces\ReminderInterface;
use App\Interfaces\NotifikasiInterface;
use App\Http\Resources\PresentasiResource;
use App\Repositories\NotifikasiRepository;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\JadwalPresentasiResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class NotifikasiController extends Controller
{

    private ReminderInterface $reminder;
    private NotifikasiInterface $notifikasi;
    private RevisiService $revisiService;
    private NotifikasiRepository $repo;

    public function __construct(ReminderInterface $reminder, NotifikasiInterface $notifikasi, RevisiService $revisiService, NotifikasiRepository $notifikasiRepo)
    {
        $this->reminder = $reminder;
        $this->notifikasi = $notifikasi;
        $this->revisiService = $revisiService;
        $this->repo = $notifikasiRepo;
    }
    /**
     * Display a listing of the resource.
     */
    /**
     * GET /notifications
     * Ambil semua notifikasi user login
     */
    public function index()
    {
        try {
            $userId = Auth::id();

            $data = $this->repo
                ->getAll();
                // ->where('id_user', $userId)
                // ->sortByDesc('created_at')
                // ->values();

            return Api::response(
                $data,
                'Daftar notifikasi berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            Log::error("Gagal mengambil notifikasi: " . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan saat mengambil notifikasi',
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Notifikasi $notifikasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notifikasi $notifikasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notifikasi $notifikasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notifikasi $notifikasi)
    {
        //
    }

    /**
     * PATCH /notifications/{id}/read
     * Tandai notifikasi tertentu sebagai dibaca
     */
   public function markAsRead(string $id)
{
    try {
        $userId = Auth::id();

        $notification = $this->notifikasi->markAsRead($userId, $id);

        if (!$notification) {
            return Api::response(
                null,
                'Notifikasi tidak ditemukan atau sudah dibaca',
                Response::HTTP_NOT_FOUND
            );
        }

        return Api::response(
            $notification,
            'Notifikasi ditandai sebagai dibaca',
            Response::HTTP_OK
        );
    } catch (\Exception $e) {
        Log::error("Gagal markAsRead: " . $e->getMessage());

        return Api::response(
            null,
            'Terjadi kesalahan saat update notifikasi',
            Response::HTTP_BAD_REQUEST
        );
    }
}

    /**
     * PATCH /notifications/read-all
     * Tandai semua notifikasi user sebagai dibaca
     */
    public function markAllAsRead()
{
    try {
        $userId = Auth::id();

        $total = $this->notifikasi->markAllAsRead($userId);

            return Api::response(
                null,
                'Semua notifikasi ditandai sebagai dibaca',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            
            Log::error("Gagal markAllAsRead: " . $e->getMessage());

        return Api::response(
            [
                'total_updated' => $total,
                'notifications' => $notifications
            ],
            'Semua notifikasi ditandai sebagai dibaca',
            Response::HTTP_OK
        );
    } catch (\Exception $e) {
        Log::error("Gagal markAllAsRead: " . $e->getMessage());

        return Api::response(
            null,
            'Terjadi kesalahan saat update semua notifikasi',
            Response::HTTP_BAD_REQUEST
        );
    }
}


    public function jurnal()
    {
        try {
            $idPeserta = Auth::user()->peserta->id ?? null;
            if (!$idPeserta) {
                return Api::response(
                    null,
                    'Peserta tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            Log::info('ReminderController@jurnal dipanggil', ['peserta_id' => $idPeserta]);

            $data = $this->reminder->checkJurnal($idPeserta);

            return Api::response(
                $data,
                'Status jurnal berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            Log::error("Gagal mengambil status jurnal: " . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan saat mengambil status jurnal',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function presentasi()
    {
        try {
            $user = Auth::user();
            $idPeserta = $user->peserta->id ?? null;

            if (!$idPeserta) {
                return Api::response(
                    null,
                    'Peserta tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }
            
            $data = $this->reminder->getPresentasi($idPeserta);

            return Api::response(
                PresentasiResource::collection($data),
                'Jadwal presentasi berhasil diambil',
                Response::HTTP_OK
            );
            
        } catch (\Throwable $th) {

            Log::error("Gagal mengambil jadwal presentasi", [
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }


    public function piket()
    {
        
        try {
            $idPeserta = Auth::user()->peserta->id ?? null;
            if (!$idPeserta) {
                return Api::response(
                    null,
                    'Peserta tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            $data = $this->reminder->getPiket($idPeserta);
            
            return Api::response(
                PiketResource::collection($data),
                'Jadwal piket berhasil diambil',
                Response::HTTP_OK
            );
            
        } catch (\Exception $e) {

            // Simpan error di log untuk debugging
            Log::error('NotifikasiController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(
                null,
                $e->getMessage(), // ⬅️ WAJIB
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function accRevisi(int $id)
    {
        try {
            $revisi = $this->revisiService->accRevisi($id);

            return Api::response(
                $revisi,
                'Revisi berhasil di-ACC',
                Response::HTTP_OK
            );
        } catch (ModelNotFoundException $e) {
            return Api::response(
                null,
                'Revisi tidak ditemukan',
                Response::HTTP_NOT_FOUND
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Terjadi kesalahan saat ACC revisi',
                Response::HTTP_BAD_REQUEST
            );
        }
    }
    
}