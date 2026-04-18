<?php

namespace App\Helpers;

class GenerateNomorSuratHelper
{
    public static function formatNomorSP(int $number): string
    {
        $nomor = str_pad($number, 4, '0', STR_PAD_LEFT);
        $jenis = 'SP';
        $instansi = 'HMTI';
        $tahun = date('Y');

        return "{$nomor}/{$jenis}/{$instansi}/{$tahun}";
    }
}