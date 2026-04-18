<?php

namespace App\Interfaces;

use App\Models\SuratPenerimaan;

interface SuratPenerimaanInterface
{
    public function store(array $data): SuratPenerimaan;
    // public function show(mixed $id): mixed;
}