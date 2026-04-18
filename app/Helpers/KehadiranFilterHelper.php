<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;

class KehadiranFilterHelper
{
    public static function apply(Builder $query, array $filters, array $searchColumns = []): Builder
    {
        return $query

            // Filter: specific date
            ->when($filters['date'] ?? null, function ($q, $date) {
                $q->whereDate('tanggal', $date);
            })

            // Filter: start date
            ->when($filters['date_from'] ?? null, function ($q, $from) {
                $q->whereDate('tanggal', '>=', $from);
            })

            // Filter: end date
            ->when($filters['date_to'] ?? null, function ($q, $to) {
                $q->whereDate('tanggal', '<=', $to);
            })

            // Filter: month
            ->when($filters['month'] ?? null, function ($q, $month) {
                $q->whereMonth('tanggal', $month);
            })

            // Filter: year
            ->when($filters['year'] ?? null, function ($q, $year) {
                $q->whereYear('tanggal', $year);
            })

            // Filter: search
            ->when($filters['search'] ?? null, function ($q, $searchTerm) use ($searchColumns) {

                $q->where(function ($q2) use ($searchTerm, $searchColumns) {

                    // default kolom jika array kosong
                    if (empty($searchColumns)) {
                        $searchColumns = ['title', 'name', 'description'];
                    }

                    foreach ($searchColumns as $column) {

                        // Cek apakah kolom adalah relasi (pakai dot)
                        if (str_contains($column, '.')) {

                            $parts    = explode('.', $column);
                            $relation = implode('.', array_slice($parts, 0, -1));
                            $field    = end($parts);

                            // Relasi
                            $q2->orWhereHas($relation, function ($relQ) use ($field, $searchTerm) {
                                $relQ->where($field, 'like', "%{$searchTerm}%");
                            });

                        } else {

                            // Kolom langsung
                            $q2->orWhere($column, 'like', "%{$searchTerm}%");
                        }
                    }
                });
            });
    }
}
