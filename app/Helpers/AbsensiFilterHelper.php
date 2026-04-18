<?php
namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class AbsensiFilterHelper
{

    protected static function parseDateInput(string $date, bool $isEnd = false): ?string
    {
        if (preg_match('/^\d{4}$/', $date)) {
            return Carbon::createFromFormat('Y', $date)
                ->{$isEnd ? 'endOfYear' : 'startOfYear'}();
        }

        if (preg_match('/^\d{4}-\d{2}$/', $date)) {
            return Carbon::createFromFormat('Y-m', $date)
                ->{$isEnd ? 'endOfMonth' : 'startOfMonth'}();
        }

        return Carbon::parse($date)
            ->{$isEnd ? 'endOfDay' : 'startOfDay'}();
    }

    public static function applySorting(
        Builder $query,
        array $filters,
        string $defaultSort = '',
        string $defaultDirection = 'desc'
    ): Builder {
        $sortBy = $filters['sort_by'] ?? $defaultSort;
        $sortDirection = $filters['sort_direction'] ?? $defaultDirection;

        // Validasi sort direction
        $sortDirection = in_array(strtolower($sortDirection), ['asc', 'desc'])
            ? strtolower($sortDirection)
            : $defaultDirection;

        $query->orderBy($sortBy, $sortDirection);

        return $query;
    }

    public static function apply(Builder $query, array $filters, array $searchColumns = []): Builder
    {
        // Date range filters
        if (isset($filters['date_from']) && $filters['date_from'] !== '') {
            $query->where('tanggal', '>=', self::parseDateInput($filters['date_from'], false));
        }

        if (isset($filters['date_to']) && $filters['date_to'] !== '') {
            $query->where('tanggal', '<=', self::parseDateInput($filters['date_to'], true));
        }

        // Filter by specific date
        if (isset($filters['date']) && $filters['date'] !== '') {
            $query->whereDate('tanggal', $filters['date']);
        }

        // Filter by month and year
        if (isset($filters['month']) && isset($filters['year'])) {
            $query->whereMonth('tanggal', $filters['month'])
                ->whereYear('tanggal', $filters['year']);
        }

        // Filter by year only
        if (isset($filters['year']) && !isset($filters['month'])) {
            $query->whereYear('tanggal', $filters['year']);
        }

        if (!empty($filters['search'])) {
            $searchTerm = $filters['search'];

            $query->where(function ($q) use ($searchTerm, $searchColumns) {

                if (empty($searchColumns)) {
                    $searchColumns = ['title', 'name', 'description'];
                }

                foreach ($searchColumns as $column) {
                    if (str_contains($column, '.')) {

                        // relasi
                        $parts = explode('.', $column);
                        $relation = implode('.', array_slice($parts, 0, -1));
                        $field = end($parts);

                        $q->orWhereHas($relation, function ($relQ) use ($field, $searchTerm) {
                            $relQ->where($field, 'like', "%{$searchTerm}%");
                        });

                    } else {

                        // kolom biasa
                        $q->orWhere($column, 'like', "%{$searchTerm}%");
                    }
                }

            });
        }

        // Filter by status
        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->whereHas('absensi', function ($q) use ($filters) {
                $q->where('status', 'like', $filters['status']);
            });
        }

        return $query;
    }
}
