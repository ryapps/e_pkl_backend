<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\User;
use Carbon\Carbon;

class PesertaFilterHelper
{
    /**
     * Apply filters to query builder
     *
     * @param Builder $query
     * @param array $filters
     * @param array $searchColumns - kolom yang bisa di-search
     * @return Builder
     */

    public static function apply(Builder $query, array $filters): Builder
    {
       // SORTING
            $sortBy = $filters['sort_by'] ?? 'created_at';
            $sortDirection = strtolower($filters['sort_direction'] ?? 'desc');

            // whitelist direction
            $sortDirection = in_array($sortDirection, ['asc', 'desc'])
                ? $sortDirection
                : 'desc';

            // whitelist kolom
            $allowedColumns = ['id', 'nama', 'created_at', 'sekolah'];
            if (!in_array($sortBy, $allowedColumns)) {
                $sortBy = 'created_at';
            }

            // special case: status magang
            if ($sortBy === 'status_magang_berakhir') {
                $query->join('magang', 'peserta.id', '=', 'magang.id_peserta')
                    ->orderBy('magang.status', $sortDirection)
                    ->select('peserta.*');
            }

            // sorting normal
            $query->orderBy($sortBy, $sortDirection);


            // Tambahan filter status_magang
            if (!empty($filters['status_magang'])) {
                $status = $filters['status_magang'];
            
                    if ($status === 'aktif') {
                        $query->whereHas('magang', function ($q){
                            $q->where(function ($m) {
                                $m->whereNull('selesai')
                                    ->orWhere('selesai', '0000-00-00')
                                    ->orWhereDate('selesai', '>', now()->toDateString());
                            });
                        });

                    } elseif ($status === 'alumni') {
                        $query->whereHas('magang', function ($q) {
                            $q->whereNotNull('selesai')
                            ->where('selesai', '!=','0000-00-00')
                            ->where('selesai', '<=', now()->toDateString());
                        })->whereDoesntHave('magang', function($q2) {
                            // Pastikan peserta tidak punya magang aktif
                            $q2->where(function($m2) {
                                $m2->whereNull('selesai')
                                ->orWhere('selesai', '0000-00-00')
                                ->orWhereDate('selesai', '>', now()->toDateString());
                            });
                        });  
                    } 
                }

           // Filter divisi magang
            if (!empty($filters['divisi'])) {
                $query->whereHas('magang.lowongan.divisi', fn($q) =>
                    $q->where('nama', 'like', "%{$filters['divisi']}%")
                );
            }

           // Filter global search (nama user + divisi)
            if (!empty($filters['search'])) {
                    $query->where(function ($q) use ($filters) {
                        $search = $filters['search'];

                        $q->where('peserta.nama', 'like', "%{$search}%") // nama peserta
                        ->orWhere('sekolah', 'like', "%{$search}%") // sekolah peserta
                        ->orWhereHas('magang', function ($m) use ($search) { // tanggal berakhir magang
                            $m->whereDate('selesai', $search); // tanggal selesai magang
                        })
                        ->orWhereHas('magang.lowongan.divisi', function ($q2) use ($search) {
                            $q2->where('nama', 'like', "%{$search}%"); // nama divisi
                        });
                    }); 
                }

            // Filter tanggal selesai magang
           if (!empty($filters['tanggal_berakhir_magang'])) {
                $query->whereHas('magang', fn($q) =>
                    $q->whereDate('selesai', $filters['tanggal_berakhir_magang'])
                );
            }

            // Filter sekolah peserta
            if (!empty($filters['sekolah'])) {
                $query->where('sekolah', 'like', "%{$filters['sekolah']}%");
            }


            // Filter user_id
            if (!empty($filters['user_id'])) {
                $query->where('id_user', $filters['user_id']);
            }
            
            // Filter jurusan (opsional, sama seperti divisi)
            if (!empty($filters['jurusan'])) {
                $query->whereHas('peserta.magang.lowongan.divisi', fn($q) =>
                    $q->where('nama', 'like', "%{$filters['divisi']}%")
                );
            }
            
            // Filter tanggal pembuatan (create_at) 
            if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
                
                $query->where(function ($q) use ($filters) {

                    //dari tanggal 
                    if (!empty($filters['date_from'])) {
                        $q->whereDate('peserta.created_at', '>=', $filters['date_from']);
                    }

                    //sampai tanggal 
                    if (!empty($filters['date_to'])){
                        $q->whereDate('peserta.created_at', '<=', $filters['date_to']);
                    }
                });
            }

            // FILTER MASA MAGANG
            if (!empty($filters['mulai']) || !empty($filters['selesai'])) {
                $query->whereHas('magang', function ($q) use ($filters) {

                    if (!empty($filters['mulai']) && !empty($filters['selesai'])) {
                        // overlap logic (lebih realistis)
                        $q->where('mulai', '<=', $filters['selesai'])
                        ->where('selesai', '>=', $filters['mulai']);
                    } else {
                        if (!empty($filters['mulai'])) {
                            $q->whereDate('mulai', '>=', $filters['mulai']);
                        }

                        if (!empty($filters['selesai'])) {
                            $q->whereDate('selesai', '<=', $filters['selesai']);
                        }
                    }
                });
            }

            // FILTER SISTEM MAGANG
            if (!empty($filters['sistem_magang'])) {

                $allowedSistem = ['online', 'offline'];

                if (in_array($filters['sistem_magang'], $allowedSistem)) {
                    $query->whereHas('magang', function ($q) use ($filters) {
                        $q->where('status_magang', $filters['sistem_magang']);
                    });
                }
            }

            return $query;
        }
}