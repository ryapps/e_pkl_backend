<?php

namespace App\Http\Handlers;

class FormatTanggalHandler
{
    /**
     * Create a new class instance.
     */
    public function formatTanggalRange($mulai, $selesai)
    {
        return \Carbon\Carbon::parse($mulai)->translatedFormat('d F Y')
            . ' - ' .
            \Carbon\Carbon::parse($selesai)->translatedFormat('d F Y');
    }
}
