<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PesertaInterface extends GetAllInterface, CreateInterface, DeleteInterface, FindInterface, UpdateInterface
{
    public function getPesertaWithDetail(string $id): ?object;
    // public function getByCabang(int $idCabang, array $filters = [], int $perPage = 10);
    public function getByDivisi($idDivisi);
    public function getJurnalPeserta($idCabang);
    public function getJurnalByPeriode(string $idPeserta, string $startDate, string $endDate);
    public function getKehadiranPeserta($idCabang);
    public function getDivisiRoute($idCabang);
    public function getByProgress($idMentor);
    public function getDetailProgressByMentor($idMentor, $idPeserta);
    public function getRouteById($idPeserta);
    public function getByProgressPaginated($idMentor, int $offset, int $limit);
    public function countByProgress($idMentor);
    public function getAll(): Collection;
    public function updateDivisi($magang, array $data);
    public function getPesertaByCabang(string $idCabang,  array $filters = [], int $perPage);
    public function getDetailPesertaByCabang($idPeserta);
    public function findWithRelations(string  $id, array $relations);
    public function getDetailPesertaByPerusahaan($idPeserta);
    public function getByPerusahaan(string $idPerusahaan, array $filters = [], int $perPage = 10);
    public function getDetailProfileByPesertaId($idPeserta);
    public function getJurnalByPesertaId($idPeserta, array $filters = []);
    // function untuk detail statistik perusahaan role superadmin
    public function countPeserta($perusahaanId);
    public function statistikPeserta($cabangId);
    public function getByMentor(string $idMentor, array $filters = [], int $perPage = 10);
    //ambil detail jurnal peserta role perusahaan
    public function findById(string $idJurnal);
}
