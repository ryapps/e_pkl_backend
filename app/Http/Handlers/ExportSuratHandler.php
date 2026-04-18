<?php

namespace App\Http\Handlers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SuratCabangExport;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Resources\SuratPeringatanCabangResource;
use App\Http\Resources\SuratPeringatanPerusahaanResource;
use App\Http\Resources\DetailSuratPeringatanPerusahaanResource;

class ExportSuratHandler
{
    protected $data;

    public function __construct($data)
    {
        // Bisa berupa Collection atau single Model
        $this->data = $data;
    }

    // Export ke Excel cabang
    public function toExcel(string $fileName = 'surat-peringatan-cabang.xlsx')
    {
        return Excel::download(new SuratCabangExport($this->data), $fileName);
    }

    // Export ke PDF langsung dari data (tanpa view blade)
    /**
     * EXPORT ALL DATA – PDF TABEL
     */
    /**
     * EXPORT ALL DATA sp cabang PDF (TABLE)
     */
    public function toPdfTable(string $fileName = 'data-surat-peringatan-cabang.pdf')
    {
        // Pastikan selalu collection
        $collection = $this->data instanceof Collection
            ? $this->data
            : collect([$this->data]);

        // Gunakan resource (yang sudah kamu buat)
        $rows = SuratPeringatanCabangResource::collection($collection)->resolve();

        // Tambahkan nomor urut agar tidak pakai UUID
        foreach ($rows as $i => &$row) {
            $row['number'] = $i + 1;
        }

        // Pastikan ada key `tanggal` sesuai view (format d-m-Y)
        foreach ($rows as &$row) {
            $row['tanggal'] = isset($row['timestamp']) && $row['timestamp'] ? date('d-m-Y', strtotime($row['timestamp'])) : (isset($row['created_at']) && $row['created_at'] ? date('d-m-Y', strtotime($row['created_at'])) : null);
        }

        // Export pakai Blade
        $pdf = Pdf::loadView('surat.data-sp', [
            'rows' => $rows
        ])->setPaper('a4', 'landscape');

        return $pdf->download($fileName);
    }


    /**
     * DOWNLOAD DETAIL SP cabang – PAKAI KOP SURAT
     */
    public function toPdfDetail(string $fileName = 'detail-surat-peringatan.pdf')
    {
        // Ambil data lengkap dari Resource
        $data = (new \App\Http\Resources\DetailSuratPeringatanCabangResource($this->data))
            ->toArray(request());

        // Render PDF pakai Blade yang kamu punya
        $pdf = Pdf::loadView('surat.peringatan', [
            //kop surat
            'logo'                      => public_path('images/logo.png'),
            'cabang'                => $data['kop']['nama'],
            'alamat_cabang'         => $data['kop']['alamat'],
            'no_telepon'                => $data['kop']['telepon'],

            // data sp
            'nomor_surat'                  => $data['sp']['nomor_surat'] ?? ($data['sp']['no_surat'] ?? null),
            'nama'                      => $data['sp']['nama'] ?? null,
            'sekolah'                   => $data['sp']['sekolah'] ?? null,
            'keterangan'                => $data['sp']['keterangan_sp'] ?? ($data['sp']['keterangan'] ?? null),
            'tanggal'                   => isset($data['sp']['timestamp']) && $data['sp']['timestamp'] ? date('d-m-Y', strtotime($data['sp']['timestamp'])) : (isset($data['sp']['created_at']) && $data['sp']['created_at'] ? date('d-m-Y', strtotime($data['sp']['created_at'])) : null),
            'status'                    => $data['sp']['status_sp'] ?? ($data['sp']['status'] ?? null),
            'tahun'                     => now()->year,
        ]);

        return $pdf->download($fileName);
    }


    // Export ke Excel perusahaan
    public function toExcelPerusahaan(string $fileName = 'surat-peringatan-perusahaan.xlsx')
    {
        return Excel::download(new SuratCabangExport($this->data), $fileName);
    }

    // Export ke PDF langsung dari data (tanpa view blade)
    /**
     * EXPORT ALL DATA – PDF TABEL
     */
    /**
     * EXPORT ALL DATA sp perusahaan PDF (TABLE)
     */
    public function toPdfTablePerusahaan(string $fileName = 'data-surat-peringatan-perusahaan.pdf')
    {
        // Pastikan selalu collection
        $collection = $this->data instanceof Collection
            ? $this->data
            : collect([$this->data]);

        // Gunakan resource (yang sudah kamu buat)
        $rows = SuratPeringatanPerusahaanResource::collection($collection)->resolve();

        // Tambahkan nomor urut agar tidak pakai UUID
        foreach ($rows as $i => &$row) {
            $row['number'] = $i + 1;
        }

        // Export pakai Blade
        // Pastikan key yang dipakai view tersedia: `keterangan`, `status`, `tanggal`
        foreach ($rows as &$row) {
            $row['keterangan'] = $row['keterangan_sp'] ?? $row['keterangan'] ?? null;
            $row['status'] = $row['status_sp'] ?? $row['status'] ?? null;
            $row['tanggal'] = isset($row['timestamp']) && $row['timestamp'] ? date('d-m-Y', strtotime($row['timestamp'])) : (isset($row['created_at']) && $row['created_at'] ? date('d-m-Y', strtotime($row['created_at'])) : null);
        }

        $pdf = Pdf::loadView('surat.data-sp-perusahaan', [
            'rows' => $rows
        ])->setPaper('a4', 'landscape');

        return $pdf->download($fileName);
    }
    //download detail sp perusahaan ke pdf
    public function toPdfDetailPerusahaan(string $fileName = 'detail-surat-peringatan.pdf')
    {
        // Ambil data lengkap dari Resource
        $data = (new DetailSuratPeringatanPerusahaanResource($this->data))
            ->toArray(request());

        // Render PDF pakai Blade yang kamu punya
        $pdf = Pdf::loadView('surat.peringatan-perusahaan', [
            //kop surat
            'logo'                      => public_path('images/logo.png'),
            'perusahaan'                => $data['kop']['nama'],
            'alamat_perusahaan'         => $data['kop']['alamat'],
            'no_telepon'                => $data['kop']['telepon'],

            // data sp
            'nomor_surat'                  => $data['sp']['nomor_surat'] ?? ($data['sp']['no_surat'] ?? null),
            'nama'                      => $data['sp']['nama'] ?? null,
            'sekolah'                   => $data['sp']['sekolah'] ?? null,
            'keterangan'          => $data['sp']['keterangan_sp'] ?? ($data['sp']['keterangan_surat'] ?? $data['sp']['keterangan'] ?? null),
            'tanggal'                   => isset($data['sp']['timestamp']) && $data['sp']['timestamp'] ? date('d-m-Y', strtotime($data['sp']['timestamp'])) : (isset($data['sp']['created_at']) && $data['sp']['created_at'] ? date('d-m-Y', strtotime($data['sp']['created_at'])) : null),
            'status'                    => $data['sp']['status_sp'] ?? ($data['sp']['status'] ?? null),
            'tahun'                     => now()->year,
        ]);

        return $pdf->download($fileName);
    }
}
