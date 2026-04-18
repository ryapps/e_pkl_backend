<?php

namespace App\Helpers;

class MentorHelper
{
    /**
     * Terapkan filter umum untuk Mentor
     */
    public static function applyMentorFilters($query, array $filters = [], $id_cabang = null)
    {
        // Filter id cabang
        $query->when($id_cabang, function ($q) use ($id_cabang) {
            $q->where('id_cabang', $id_cabang);
        });

        // Search fleksibel: nama mentor atau nama divisi
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                    ->orWhereHas('divisi', function ($d) use ($search) {
                        $d->where('nama', 'like', "%$search%");
                    });
            });
        });

        // Sorting created_at
        $query->when($filters['sort_order'] ?? null, function ($q, $order) {
            $q->orderBy('created_at', $order); // 'asc' / 'desc'
        }, function ($q) {
            $q->orderBy('created_at', 'desc'); // default terbaru → terlama
        });

        return $query;
    }
}
