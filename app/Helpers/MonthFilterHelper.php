<?php

namespace App\Helpers;

class MonthFilterHelper
{
    public static function format($angka)
    {
        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return $bulan[$angka] ?? '';
    }

    public static function formatStatistikBulanan($data): array
    {
        $result = [];

        foreach (range(1, 12) as $bulan) {
            $result[$bulan] = [
                'bulan' => $bulan,
                'total_hadir' => $data[$bulan] ?? 0,
            ];
        }

        return $result;
    }
}
