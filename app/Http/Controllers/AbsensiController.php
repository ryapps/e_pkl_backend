<?php
namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\AbsensiHandler;
use App\Http\Requests\AbsensiMasukRequest;
use App\Http\Requests\AbsensiPulangRequest;
use App\Http\Resources\AbsensiDetailResource;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Interfaces\AbsensiInterface;
use App\Interfaces\KehadiranInterface;
use App\Http\Resources\KehadiranResource;
use App\Http\Resources\AbsensiResource;
use App\Interfaces\RekapKehadiranInterface;
use Symfony\Component\HttpFoundation\Response;

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        private RekapKehadiranInterface $rekapKehadiranInterface,
        private KehadiranInterface $kehadiranInterface,
        private AbsensiInterface $absensiInterface,
        private AbsensiHandler $handler,
    ) {
    }
    //function baru total absensi RekapKehadiranRepository
    public function getRekapAbsensi()
    {
        try {
            $data = $this->rekapKehadiranInterface->getAll();
            return Api::response(
                $data,
                'Berhasil mengambil data rekap absensi.'
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function updateTanggal(Request $request, $id) //untuk ubah tanggal
    {
        DB::beginTransaction();
        try {
            $data = $this->kehadiranInterface->updateTanggal($request, $id);

            DB::commit();
            return Api::response($data, 'Tanggal berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function index()
    {
        try {
            $data = $this->absensiInterface->getAll();
            return Api::response($data, 'Data absensi berhasil diambil');
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function getTotalAbsensi() //mengambil data total absensi
    {
        try {
            $data = $this->rekapKehadiranInterface->getAll();
            return Api::response($data, 'Data rekap kehadiran berhasil diambil');
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function getAbsensi(Request $request)  //mengambil data absensi
    {
        // filter
        $perPage = $request->get('per_page', 10);
        $filters = $request->only([
            'date_from',
            'date_to',
            'date',
            'search',
            'sort_direction',
            'status'
        ]);

        try {
            // untuk mengambil data menggunakan handler
            $data = $this->handler->getAbsensi($filters, $perPage);
            return Api::response(new AbsensiResource($data), 'Data status otomatis berhasil diambil', 200, PaginateHelper::getPaginate($data['data_absensi'])); // menggunakan resource agar response nya lebih rapi
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Unified Absensi Record - Masuk, Istirahat, Kembali, Pulang
     * POST /api/absensi/record
     */
    public function recordAbsensi(Request $request)
    {
        $validated = $request->validate([
            'tipe' => 'required|in:masuk,istirahat,kembali,pulang',
            'jam' => 'required|regex:/^\d{1,2}:\d{2}(:\d{2})?$/',
            'tanggal' => 'required|date_format:Y-m-d',
            'metode' => 'nullable|in:online,rfid', // hanya untuk masuk
        ]);

        // Inject id_peserta dari auth token
        $validated['id_peserta'] = auth('sanctum')->user()->peserta->id;

        DB::beginTransaction();
        try {
            $result = $this->handler->recordAbsensi($validated);

            DB::commit();

            return Api::response(
                $result,
                'Absensi ' . $validated['tipe'] . ' berhasil dicatat',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            DB::rollBack();

            return Api::response(
                null,
                'Gagal mencatat absensi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Absensi Masuk (Deprecated - gunakan /api/absensi/record)
     */
    public function absensiMasuk(AbsensiMasukRequest $request)
    {
        $validated = $request->validated();
        $validated['id_peserta'] = auth('sanctum')->user()->peserta->id;

        DB::beginTransaction();
        try {
            $absensi = $this->handler->absensiMasuk($validated);

            DB::commit();

            return Api::response(
                new AbsensiDetailResource($absensi),
                'Absensi masuk berhasil dicatat',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            DB::rollBack();

            return Api::response(
                null,
                'Gagal mencatat absensi masuk: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Absensi Pulang (Deprecated - gunakan /api/absensi/record)
     */
    public function absensiPulang(AbsensiPulangRequest $request)
    {
        $validated = $request->validated();
        $validated['id_peserta'] = auth('sanctum')->user()->peserta->id;

        DB::beginTransaction();
        try {
            $absensi = $this->handler->absensiPulang($validated);

            DB::commit();

            return Api::response(
                new AbsensiDetailResource($absensi),
                'Absensi pulang berhasil dicatat',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();

            return Api::response(
                null,
                'Gagal mencatat absensi pulang: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Get Status Absensi Peserta Pada Hari Tertentu
     * GET /api/absensi/status/{id_peserta}/{tanggal}
     */
    public function getStatusAbsensi(string $idPeserta, string $tanggal)
    {
        try {
            $status = $this->handler->getStatusAbsensi($idPeserta, $tanggal);

            if (!$status) {
                return Api::response(
                    null,
                    'Belum ada absensi untuk tanggal tersebut',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                $status,
                'Status absensi berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil status absensi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * List Absensi Peserta - Lengkap sesuai design (Nama, Tanggal, Masuk, Kembali, Istirahat, Pulang, Keterangan)
     * GET /api/absensi/list?date_from=2026-03-01&date_to=2026-03-31&sort_direction=desc&per_page=10
     */
    public function getListAbsensi(Request $request)
    {
        try {
            $idPeserta = auth('sanctum')->user()->peserta->id;
            $perPage = $request->get('per_page', 10);
            $filters = $request->only([
                'date_from',
                'date_to',
                'sort_direction',
            ]);

            // Get paginated data dari handler
            $paginatedData = $this->handler->getListAbsensiPeserta($idPeserta, $filters, $perPage);

            // Format response sesuai design
            $formatted = $this->handler->formatListAbsensi($paginatedData);

            return Api::response(
                $formatted['data'],
                'List absensi berhasil diambil',
                Response::HTTP_OK,
                $formatted['pagination']
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil list absensi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Get List Absensi - untuk cabang & perusahaan (sama)
     * Keduanya bisa lihat semua data dengan filtering
     * GET /api/cabang-absensi/list-absensi?date_from=2026-03-01&date_to=2026-03-31&per_page=10
     * GET /api/perusahaan-absensi/list-absensi?date_from=2026-03-01&search=Budi&per_page=10
     */
    public function getListAbsensiAll(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $filters = $request->only([
                'date_from',
                'date_to',
                'search',
                'sort_direction',
                'status',
            ]);

            // Get paginated data dari handler
            $paginatedData = $this->handler->getListAbsensi($filters, $perPage);

            return Api::response(
                $paginatedData->getCollection(),
                'List absensi berhasil diambil',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($paginatedData)
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil list absensi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}

