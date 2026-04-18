<?php

namespace App\Interfaces;

use App\Models\Surat;

interface SuratAdminInterface
{
    public function createPeringatan(array $data);
    public function createSurat(array $data);
    public function findSurat(string $id);
}
