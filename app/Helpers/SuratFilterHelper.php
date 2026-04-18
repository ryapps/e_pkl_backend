<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;


class SuratFilterHelper
{
    public static function apply(Builder $query, array $filters): Builder
    {
        // Filter divisi/jurusan
        if (!empty($filters['divisi'])) {
            $query->whereHas('peserta.jurusan', fn($q) =>
                $q->where('nama', 'like', "%{$filters['jurusan']}%")
            );
        }

        // Filter nama peserta
        if (!empty($filters['nama'])) {
            $query->whereHas('peserta.user', fn($q) =>
                $q->where('nama', 'like', "%{$filters['nama']}%")
            );
        }

        // Filter tanggal selesai magang
        if (!empty($filters['selesai_magang'])) {
            $query->whereHas('peserta.magang', fn($q) =>
                $q->whereDate('selesai', $filters['selesai_magang'])
            );
        }

        // Filter nomor surat
        if (!empty($filters['nomor_surat'])) {
            $query->where('no_surat', 'like', "%{$filters['nomor_surat']}%");
        }

        // Global search (nama peserta, nomor surat, divisi)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            // grub searching ssupaya QR tidak merusak query utama
            $query->where(function ($q) use ($search) {
                $q->whereHas('peserta.user', fn($q) =>
                    $q->where('nama', 'like', "%{$search}%")
                )
                ->orWhere('no_surat', 'like', "%{$search}%")
                ->orWhereHas('peserta.magang.lowongan.divisi', fn($q) =>
                    $q->where('nama', 'like', "%{$search}%")
                );
            });


        
        }
        return $query;
    }
}
