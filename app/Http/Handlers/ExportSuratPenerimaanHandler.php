<?php

namespace App\Http\Handlers;

use Barryvdh\DomPDF\PDF;
use App\Helpers\FileHelper;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SuratPenerimaanExport;
use App\Models\Perusahaan;

use function Spatie\LaravelPdf\Support\pdf;
use App\Repositories\SuratPenerimaanRepository;

class ExportSuratPenerimaanHandler
{
    public function __construct(
        protected SuratPenerimaanRepository $repository,
        protected FileHelper $fileHelper,
    ) {}

    private function formatUserData($item)
    {
        static $number = 1;
        return [
            'Nomor'        => $number++,
            'Nama'         => $item->nama,
            'Jurusan'      => $item->jurusan,
            'Nomer Surat'        => $item->nomer_surat,
            'Selesai Magang'    => $item->selesai_magang,
        ];
    }

    private function formatDetail($item)
    {
        return [
            'logo' => storage_path(
                'app/public/' . $item->perusahaan->profil_background
            ),

            'perusahaan' => $item->perusahaan->nama,
            'email_perusahaan' => $item->perusahaan->email_penanggung_jawab,
            'website' => $item->perusahaan->website,
            'alamat_perusahaan' => $item->perusahaan->alamat,
            'kecamatan' => $item->perusahaan->kecamatan,
            'kota' => $item->perusahaan->kota,
            'provinsi' => $item->perusahaan->provinsi,
            'telepon' => $item->perusahaan->telepon,
            'nama_penanggung_jawab' => $item->perusahaan->nama_penanggung_jawab,
            'jabatan_penanggung_jawab' => $item->perusahaan->jabatan_penanggung_jawab,

            'nomer_surat' => $item->nomer_surat,

            // peserta
            'nama' => $item->nama,
            'jurusan' => $item->jurusan,
            'selesai_magang' => $item->selesai_magang,

        ];
    }

    public function ExportPDF($filters, $perPage)
    {
        $data = $this->repository->getAll($filters, $perPage)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item));

        return $this->fileHelper->exportPDF('exports.surat-list-penerimaan', ['title' => 'List Surat Penerimaan', 'data'  => $data,], date('Ymd_His') . '_' . '.pdf');
    }

    public function detailExport(string $id)
    {
        $data = $this->repository->getDetail($id);
        $item = $this->formatDetail($data);
        return $this->fileHelper->exportPDF('surat.detail-penerimaan', $item, date('Ymd_His') . '_' . '.pdf');
    }

    public function exportExcel($filters, $perPage)
    {
        $data = $this->repository->getAll($filters, $perPage)
            ->getCollection()->map(function ($item, $index) {
                $item->number = $index + 1; //agar di absensi export hanya mereturn number tidak number++
                return $item;
            });

        return Excel::download(new SuratPenerimaanExport($data), date('Ymd_His') . '_' . '.xlsx');
    }
}
