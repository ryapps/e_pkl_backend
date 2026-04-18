<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Models\Magang;

interface MagangInterface extends CreateInterface, DeleteInterface, FindInterface
{
    public function alreadyApplyMagang($idPeserta, $idPerusahaan);
    public function alreadyApplyLowongan($idPeserta, $idLowongan);
    public function getAll($id);
    public function findByPesertaAndCabang($id_peserta, $id_cabang);
    public function updateStatus(string $id, array $data): Magang;
    public function updateByPesertaAndCabang($id_peserta, $id_cabang, array $data);
    public function countDiterimaByLowongan(string $lowonganId): int;
    public function countPendaftar($lowonganId);
    public function countPesertaPerBulan($id_cabang);
    public function getMagangPerDivisi($id_cabang);
    public function getPesertaByCabang($id_cabang);
    public function countPesertaByPerusahaan($id_perusahaan);
    public function countPesertaMenungguByPerusahaan($id_perusahaan);
    public function countAlumniByPerusahaan($id_perusahaan);
    public function countPendaftarPerCabangPerBulan($id_cabang);
    public function getAllByPeserta();
}