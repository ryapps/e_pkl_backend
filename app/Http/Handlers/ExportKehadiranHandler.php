<?php

namespace App\Http\Handlers;

use App\Models\Kehadiran;
use App\Helpers\FileHelper;
use Illuminate\Http\Request;
use App\Exports\AbsensiExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Interfaces\KehadiranInterface;
use App\Repositories\KehadiranRepository;
use Illuminate\Support\Facades\Auth;

class ExportKehadiranHandler
{
    public function __construct(protected KehadiranRepository $repo, protected FileHelper $fileHelper, protected KehadiranInterface $interface) {}

    private function formatUserData($item)
    {
        static $number = 1;
        return [
            'Nomor'        => $number++,
            'Nama'         => $item->peserta?->user?->nama,
            'Tanggal'      => $item->tanggal,
            'Masuk'        => $item->jam_masuk,
            'Istirahat'    => $item->jam_istirahat,
            'Kembali'      => $item->jam_kembali,
            'Pulang'       => $item->jam_pulang,
            'Status'       => $item->absensi?->status_masuk,
        ];
    }

    /**
     * Export PDF - Auto-detect role dan filter data
     * - Peserta: hanya data diri sendiri
     * - Cabang: data peserta cabang
     * - Perusahaan: semua data perusahaan
     */
    public function ExportPDF($filters, $perPage)
    {
        $user = Auth::user();
        $role = $user->roles?->first()?->name;

        // Filter berdasarkan role
        if ($role === 'peserta') {
            // Peserta hanya export data diri sendiri
            $filters['id_peserta'] = $user->peserta->id;
        } elseif ($role === 'cabang') {
            // Cabang hanya export data peserta cabang mereka
            $filters['id_cabang'] = $user->cabang->id;
        }
        // Perusahaan: no filter, export semua

        $data = $this->interface->getAllKehadiran($filters, $perPage)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item));

        return $this->fileHelper->exportPDF('exports.kehadiran', [
            'title' => 'Laporan Kehadiran',
            'data'  => $data,
        ], date('Ymd_His') . '_kehadiran.pdf');
    }

    /**
     * Export Excel - Auto-detect role dan filter data
     * - Peserta: hanya data diri sendiri
     * - Cabang: data peserta cabang
     * - Perusahaan: semua data perusahaan
     */
    public function ExportExcel($filters, $perPage)
    {
        $user = Auth::user();
        $role = $user->roles?->first()?->name;

        // Filter berdasarkan role
        if ($role === 'peserta') {
            // Peserta hanya export data diri sendiri
            $filters['id_peserta'] = $user->peserta->id;
        } elseif ($role === 'cabang') {
            // Cabang hanya export data peserta cabang mereka
            $filters['id_cabang'] = $user->cabang->id;
        }
        // Perusahaan: no filter, export semua

        $data = $this->interface->getAllKehadiran($filters, $perPage)
            ->getCollection()->map(function ($item, $index) {
                $item->number = $index + 1;
                return $item;
            });

        return Excel::download(
            new AbsensiExport($data),
            date('Ymd_His') . '_kehadiran.xlsx'
        );
    }
}