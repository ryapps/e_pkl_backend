<?php

namespace App\Http\Handlers;

use App\Models\Peserta;
use App\Models\SuratPeringatan;
use App\Helpers\FileHelper;
use App\Helpers\QueryFilterHelper;
use App\Helpers\GenerateNomorSuratHelper;
use App\Interfaces\UserInterface;
use App\Interfaces\SuratInterface;
use App\Interfaces\SuratCabangInterface;
use App\Interfaces\SuratPerusahaanInterface;
use App\Http\Resources\SuratPenerimaanResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SuratHandler
{
    protected SuratInterface $repository;
    protected FileHelper $fileHelper;
    protected SuratCabangInterface $suratCabangInterface;
    protected SuratPerusahaanInterface $suratPerusahaanInterface;
    protected UserInterface $userRepository;

    public function __construct(
        SuratInterface $repository,
        FileHelper $fileHelper,
        SuratCabangInterface $suratCabangInterface,
        SuratPerusahaanInterface $suratPerusahaanInterface,
        UserInterface $userRepository
    ) {
        $this->repository = $repository;
        $this->fileHelper = $fileHelper;
        $this->suratCabangInterface = $suratCabangInterface;
        $this->suratPerusahaanInterface = $suratPerusahaanInterface;
        $this->userRepository = $userRepository;
    }

    /* =====================================================
     * EXPORT & MAPPING
     * ===================================================== */

    private function mapData(array $filters = [])
    {
        $jenis = $filters['jenis'] ?? null;
        $collection = $this->getRfid($jenis, $filters);

        return SuratPenerimaanResource::collection($collection)->resolve();
    }

    public function exportExcel(array $filters = [])
    {
        return $this->fileHelper->exportExcel(
            $this->mapData($filters),
            ['Number', 'Nama Peserta', 'Jurusan', 'No Surat', 'Selesai Magang'],
            'surat.xlsx'
        );
    }

    public function exportPdf(array $filters = [])
    {
        return $this->fileHelper->exportPdf(
            'surat.surat',
            [
                'title' => 'Laporan Surat',
                'data'  => $this->mapData($filters),
            ],
            'surat.pdf'
        );
    }

    /* =====================================================
     * SURAT CABANG & PERUSAHAAN
     * ===================================================== */

    /**
     * Create Surat Peringatan Cabang
     * Handler = Logic only (tidak ada DB query/transaction)
     * Transaction di controller
     */
    public function createSuratCabang(array $data, $user)
    {
        // Validasi
        $idCabang = $user->id_cabang_aktif;

        if (!$idCabang) {
            throw new \Exception('Cabang tidak ditemukan', 400);
        }

        // Ambil data terakhir via repository
        $lastSP = $this->suratCabangInterface->getLastSPModel($idCabang);
        
        // Generate nomor surat
        $data['nomor_surat'] = $this->generateNomorSPFromLastSP($lastSP);
        $data['id_cabang'] = $idCabang;
        
        // Return data yang sudah siap, repository akan handle create
        return $this->suratCabangInterface->create($data);
    }

    /**
     * Create Surat Peringatan Perusahaan
     * Handler = Logic only (tidak ada DB query/transaction)
     * Transaction di controller
     */
    public function createSuratPerusahaan(array $data, $user)
    {
        // Validasi
        $idPerusahaan = $user->perusahaan?->id 
                     ?? $user->id_perusahaan 
                     ?? session('id_perusahaan')
                     ?? $user->id;
        
        if (!$idPerusahaan) {
            throw new \Exception('Perusahaan tidak ditemukan', 400);
        }

        // Ambil data terakhir via repository
        $lastSP = $this->suratPerusahaanInterface->getLastSPModel($idPerusahaan);
        
        // Generate nomor surat
        $data['nomor_surat'] = $this->generateNomorSPFromLastSP($lastSP);
        $data['id_perusahaan'] = $idPerusahaan;
        
        // Return data yang sudah siap, repository akan handle create
        return $this->suratPerusahaanInterface->create($data);
    }

    public function getSuratByCabang(?string $jenis = null, array $filters = [])
    {
        return $this->repository->getAllWithFilter(
            Auth::user()->id_cabang_aktif,
            $jenis,
            $filters
        );
    }

    public function exportAllSP(array $filters, string $type, string $idCabang)
    {
        $allSP = $this->suratCabangInterface->getAllSPByCabang($idCabang, $filters, 0);
        $exportHandler = new ExportSuratHandler($allSP);

        return $type === 'pdf'
            ? $exportHandler->toPdfTable('all-data-surat-peringatan.pdf')
            : $exportHandler->toExcel('all-data-surat-peringatan.xlsx');
    }

    public function exportAllSPPerusahaan(array $filters, string $type, string $idCabang)
    {
        $allSP = $this->suratPerusahaanInterface->getAllSPByPerusahaan($idCabang, $filters, 0);
        $exportHandler = new ExportSuratHandler($allSP);

        return $type === 'pdf'
            ? $exportHandler->toPdfTablePerusahaan('all-data-surat-peringatan.pdf')
            : $exportHandler->toExcelPerusahaan('all-data-surat-peringatan.xlsx');
    }

    /* =====================================================
     * NOMOR SURAT (PALING PENTING)
     * ===================================================== */

    /**
     * 🔥 INI YANG SEBELUMNYA HILANG
     * Dipanggil controller SETELAH lockForUpdate
     */
    public function generateNomorSPFromLastSP(?SuratPeringatan $lastSP = null): string
    {
        $year = (int) date('Y');
        $nextNumber = 1;

        if ($lastSP && $lastSP->nomor_surat) {
            if (preg_match('/^(\d{4})\/SP\/HMTI\/' . $year . '$/', $lastSP->nomor_surat, $matches)) {
                $nextNumber = ((int) $matches[1]) + 1;
            }
        }

        return sprintf('%04d/SP/HMTI/%d', $nextNumber, $year);
    }

    /**
     * Versi fallback (TANPA lock)
     */
    public function generateNomorSP(string $idCabang): string
    {
        $year = (int) date('Y');
        $lastSP = $this->suratCabangInterface->getLastSPModel($idCabang, $year);

        return $this->generateNomorSPFromLastSP($lastSP);
    }

    /**
     * Perusahaan
     */
    public function generateNomorSPPerusahaan(string $idPerusahaan): string
    {
        $year = (int) date('Y');
        $lastSP = $this->suratPerusahaanInterface->getLastSPModel($idPerusahaan, $year);

        return $this->generateNomorSPFromLastSP($lastSP);
    }

    /* =====================================================
     * SURAT PENERIMAAN
     * ===================================================== */

    public function getSuratPenerimaan(
        string $id_cabang,
        array $filters = [],
        int $perPage = 10,
        ?string $jenis = 'penerimaan',
        bool $withPeserta = true
    ) {
        $cacheKey = "surat_penerimaan_{$id_cabang}_" . md5(json_encode(func_get_args()));

        return Cache::remember($cacheKey, 360, function () use (
            $id_cabang,
            $filters,
            $perPage,
            $jenis,
            $withPeserta
        ) {
            return $this->repository->getAllByCabang(
                $id_cabang,
                $jenis,
                $withPeserta,
                $filters,
                $perPage
            );
        });
    }

    public function getSuratPenerimaanDetail(string $id_peserta)
    {
        return Cache::remember(
            "surat_penerimaan_detail_{$id_peserta}",
            360,
            fn () => $this->repository->getDetailPenerimaanByPeserta($id_peserta)
        );
    }

    public function getRfid($jenis, array $filters, int $perPage = 10)
    {
        $query = $this->repository->getAllWithFilter(
            auth()->user()->id_cabang_aktif,
            $jenis,
            $filters
        );

        if (($filters['sort_by'] ?? null) === 'nama_peserta') {
            $query = $this->userRepository->handleSorting(
                $query,
                $filters,
                'rfid.id_peserta'
            );
        }

        return $query->paginate($perPage);
    }
}
