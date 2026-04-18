<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface SuratInterface extends GetAllInterface, CreateInterface, DeleteInterface, FindInterface
{
    public function findByPeserta($id_peserta);
    public function getAllByCabang(string $id_cabang, ?string $jenis = null, bool $withPeserta = true, array $filters = [], int $perPage = 10);
    public function getStatsByCabang(int $id_cabang): array;
    // public function getSuratPenerimaanByCabangPaginate(string $idCabang, array $filters = [], int $perPage = 10): array;
    // Ambil detail 1 surat penerimaan berdasarkan ID
    // public function getSuratPenerimaanForExport(int $idCabang, array $filters = []): array;
    public function  getDetailPenerimaanByPeserta(string $idPeserta): mixed;
    public function findWithRelations($id);
    public function queryByCabang(int $idCabang);
    public function findBySuratId($id);
    public function query(): Builder;
    public function getAllForExport();
    public function getAllWithFilter(string $id_cabang, string $jenis, array $filters = []);
    // public function getAllByPerusahaan(?string $jenis = null, bool $withPeserta = true): Collection;
    public function getSuratByJenis($jenis, $currentYear, $currentMonth);
    public function handleSearch($query, $search);
    public function handlerDateRange($query, $filters);
}
