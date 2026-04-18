<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use App\Models\Presentasi;

interface PresentasiInterface extends GetAllInterface, CreateInterface, DeleteInterface, FindInterface, UpdateInterface
{
    public function find($id): ?Presentasi;
    public function index(array $filters = [], int $perPage = 10);
    public function getPresentasiPeserta(string $id_peserta);
    public function findByPesertaAndJadwal(string $id_peserta, int $id_jadwal_presentasi): ?Presentasi;
    public function store(array $data);
    public function setStatus(string $id_jadwal_presentasi, string $id_peserta, bool $status);
    public function getJadwalForPesertaByDivisi($idPeserta);
}