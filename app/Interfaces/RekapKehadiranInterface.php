<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Models\RekapKehadiran;
use Illuminate\Database\Eloquent\Model;

interface RekapKehadiranInterface extends CreateInterface, DeleteInterface, FindInterface
{
    public function findOrCreateByPeserta($peserta_id);
    public function getByPeserta(string $pesertaId);
    public function getByCabang($id_cabang);
    public function getByCabangPerBulan($id_cabang);
    public function getAll();
}
