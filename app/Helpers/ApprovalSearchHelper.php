<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ApprovalSearchHelper
{
    /**
     * Apply filter to query builder
     */
    public static function applyDaftar(Builder $query, ?string $search = null, ?string $sort = null, string $order = 'desc', int $perPage = 10, ?string $date_from = null,?string $date_to = null,?string $mulai_from = null,?string $selesai_to = null,?string $status = null)
    {
        // Filter status (menunggu, diterima, ditolak)
        if ($status && in_array($status, ['menunggu', 'diterima', 'ditolak'])) {
            $query->where('status', $status);
        }

        // Search
        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->whereHas('peserta.user', fn($u) => $u->where('nama', 'like', "%{$search}%")
                                                        ->orWhere('email', 'like', "%{$search}%"))
                ->orWhereHas('peserta', fn($p) => $p->where('sekolah', 'like', "%{$search}%")
                                                    ->orWhere('jurusan', 'like', "%{$search}%"));
            });
        }
        
        //filtering tanggal pembuatan
        if ($date_from) {
            $query->where('created_at', '>=', Carbon::parse($date_from)->startOfDay());
        }

        if ($date_to) {
            $query->where('created_at', '<=', Carbon::parse($date_to)->endOfDay());
        }

        //filtering tanggal selesai magang
        if ($mulai_from && $selesai_to) {
            $start = Carbon::parse($mulai_from)->startOfDay();
            $end   = Carbon::parse($selesai_to)->endOfDay();

            $query->where(function ($q) use ($start, $end) {
                $q->where('mulai', '<=', $end)
                ->where('selesai', '>=', $start);
            });
        }

        // Sorting
        $order = strtolower($order) === 'asc' ? 'asc' : 'desc';

        if ($sort === 'nama') {
            $query->join('peserta', 'magang.id_peserta', '=', 'peserta.id')
                ->join('users', 'peserta.id_user', '=', 'users.id')
                ->orderBy('users.nama', $order)
                ->select('magang.*'); // penting!
        } else {
            $map = [
                'sekolah'  => 'peserta.sekolah',
                'jurusan'  => 'peserta.jurusan',
                'mulai'    => 'magang.mulai',
                'selesai'  => 'magang.selesai',
            ];
            $column = $map[$sort] ?? 'magang.mulai';
            $query->orderBy($column, $order);
        }

        // Search
        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->whereHas('peserta.user', fn($u) => $u->where('nama', 'like', "%{$search}%")
                                                        ->orWhere('email', 'like', "%{$search}%"))
                ->orWhereHas('peserta', fn($p) => $p->where('sekolah', 'like', "%{$search}%")
                                                    ->orWhere('jurusan', 'like', "%{$search}%"))
                ->orWhereHas('lowongan', fn($p) => $p->where('nama', 'like', "%{$search}%")
                                                    ->orWhere('nama', 'like', "%{$search}%"));
            });
        }
        
        $order = strtolower($order) === 'asc' ? 'asc' : 'desc';
            if ($sort === 'nama') {
                // Sorting nama A-Z atau Z-A
                $query->join('peserta', 'magang.id_peserta', '=', 'peserta.id')
                    ->join('users', 'peserta.id_user', '=', 'users.id')
                    ->orderBy('users.nama', $order) // asc = A-Z, desc = Z-A
                    ->select('magang.*'); // penting agar kolom magang tetap muncul
            } elseif ($sort === 'mulai') {
                // Sorting berdasarkan tanggal mulai terbaru-terlama atau terlama-terbaru
                $query->orderBy('magang.mulai', $order); // asc = terlama → terbaru, desc = terbaru → terlama
            } elseif ($sort === 'selesai') {
                // Sorting berdasarkan tanggal selesai
                $query->orderBy('magang.selesai', $order);
            } else {
                // Sorting default untuk kolom lain
                $map = [
                    'sekolah' => 'peserta.sekolah',
                    'jurusan' => 'peserta.jurusan',
                ];
                $column = $map[$sort] ?? 'magang.mulai';
                $query->orderBy($column, $order);
            }

            // Pagination
            return $query->paginate($perPage)->withQueryString();
    }


    public static function applyIzin(Builder $query, ?string $search = null, ?string $sort = null, string $order = null, int $perPage = 10, ?string $startDate = null, ?string $endDate, ?string $status = null) 
    {
        // Filter status (menunggu, diterima, ditolak)
        if ($status && in_array($status, ['menunggu', 'diterima', 'ditolak'])) {
            $query->where('status_izin', $status);
        }

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->whereHas('peserta.user', fn($u) => $u->where('nama', 'like', "%{$search}%"))
                  ->orWhereHas('peserta', fn($p) => $p->where('sekolah', 'like', "%{$search}%")
                                                     ->orWhere('mulai', 'like', "%{$search}%"));
            });
        }

        if ($startDate) {
            $from = Carbon::parse($startDate)->startOfDay();
            $query->where('mulai', '>=', $from);
        }

        if ($endDate) {
            $to = Carbon::parse($endDate)->endOfDay();
            $query->where('selesai', '<=', $to);
        }

        $order = strtolower($order) === 'asc' ? 'asc' : 'desc';

        if ($sort === 'nama') {
            $query->join('peserta', 'izin.id_peserta', '=', 'peserta.id')
                  ->join('users', 'peserta.id_user', '=', 'users.id')
                  ->orderBy('users.nama', $order)
                  ->select('izin.*');
        } else {
            $allowedSorts = [
                'sekolah'  => 'peserta.sekolah',
                'mulai'    => 'izin.mulai',
            ];

            $column = $allowedSorts[$sort] ?? 'izin.mulai';
            $query->orderBy($column, $order);
        }

        return $query->paginate($perPage)->withQueryString();
    }
}