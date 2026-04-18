<?php

namespace App\Repositories;

use App\Models\Surat;
use GuzzleHttp\Psr7\Query;
use App\Models\SuratPenerimaan;
use App\Helpers\QueryFilterHelper;
use App\Interfaces\SuratPenerimaanInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class SuratPenerimaanRepository implements SuratPenerimaanInterface
{
    protected $model;

    public function __construct(SuratPenerimaan $model)
    {
        $this->model = $model;
    }

    public function store(array $data): SuratPenerimaan
    {
        return $this->model::create($data);
    }

    // public function show(mixed $id): mixed
    // {
    //     return $this->model->find($id);
    // }

    // public function show(mixed $id): mixed
    // {
    //     return $this->model->with([
    //         'perusahaan',
    //         'peserta.user',
    //     ])->find($id);
    // }

    public function getDetail(string $id): SuratPenerimaan
    {
        return SuratPenerimaan::with([
            'perusahaan',
            'peserta.user',
        ])->find($id);
    }

    public function getAll(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = SuratPenerimaan::query();

        $searchColumns = ['nama'];

        if (!empty($filters['date_from'])) {
            $query->whereDate('selesai_magang', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('selesai_magang', '<=', $filters['date_to']);
        }

        // ini untuk checkbox
        if (isset($filters['jurusan']) && $filters['jurusan'] !== '') {
            $filters['whereIn'] = [
                'jurusan' => (array) $filters['jurusan']
            ];
        }

        $query = QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        $query = QueryFilterHelper::applySorting($query, $filters, 'selesai_magang', 'desc');

        return $query->paginate($perPage);
    }

    //getbyauth
  public function getByAuth(int $perPage = 10)
{
    $user = auth()->user();

    return SuratPenerimaan::where(function ($q) use ($user) {

        if (!empty($user->id_cabang)) {
            $q->where('id_cabang', $user->id_cabang);
        }

        if (!empty($user->id_perusahaan)) {
            $q->orWhere('id_perusahaan', $user->id_perusahaan);
        }

    })->paginate($perPage);
}



    public function getLastGlobalNomer(): ?string
    {
        return SuratPenerimaan::lockForUpdate()
            ->selectRaw("SUBSTRING_INDEX(nomer_surat, '/', 1) as nomor")
            ->orderByRaw('CAST(nomor AS UNSIGNED) DESC')
            ->value('nomor');
    }

    public function create(array $data): SuratPenerimaan
    {
        return SuratPenerimaan::create($data);
    }
}
