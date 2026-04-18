<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;


interface ReminderInterface
{
    public function checkJurnal(string $pesertaId): array;

    public function getPresentasi(string $pesertaId): Collection;

    public function getPiket(string $pesertaId) : Collection;
    
    // public function getPiket(string $pesertaId): array;
}