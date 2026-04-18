<?php

namespace App\Interfaces;

use App\Interfaces\Base\CreateInterface;
use Illuminate\Database\Eloquent\Model;

interface JurnalInterface extends CreateInterface
{
    public function findByPesertaAndTanggal($idPeserta, $tanggal);
    public function countByPerusahaan($id_perusahaan);
    public function getRekapJurnalByPeserta(array $idPeserta);
    public function hitungJurnalPerBulan($idPeserta, $bulan, $tahun);
    public function getAllJurnal(array $filters = []);
    public function getStatistikJurnalByPesertaCabang(mixed $idPeserta, string $startDate, string $endDate): array;
    public function find(string $id): ?Model;
    public function update(string $id, array $data): Model;
    public function delete(string $id): void;
    public function getAllJurnalByPeserta(array $filters);
}