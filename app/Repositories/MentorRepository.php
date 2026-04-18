<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Interfaces\MentorInterface;
use App\Helpers\QueryFilterHelper;
use App\Models\Mentor;

class MentorRepository extends BaseRepository implements MentorInterface
{
    public function __construct(Mentor $mentor)
    {
        // assign model Mentor ke repository
        $this->model = $mentor;
    }

    /**
     * ambil semua mentor berdasarkan id_cabang, dengan filter, search, sort, dan pagination
     */
    public function getAllMentor(array $filters = [], int $perPage = 10)
    {
        // membuat query dengan relasi divisi, user, dan foto
        $query = $this->model->with(['user', 'divisi']);

        // kolom apa saja yang akan di search

        // mengambil request search lalu unset agar di query filter helper nya tidak terpanggil
        $searchTerm = $filters['search'] ?? '';
        unset($filters['search']);

        $this->handleSearch($query, $searchTerm);

        // atur filter tanggal jika ada
        $filters['date_from'] = $filters['date_from'] ?? null;
        $filters['date_to']   = $filters['date_to'] ?? null;

        // filter berdasarkan id_divisi jika ada
        if (!empty($filters['id_divisi']) && is_array($filters['id_divisi'])) {
            $query->whereIn('id_divisi', $filters['id_divisi']);
        }

        // menerapkan filter dan sorting menggunakan helper
        QueryFilterHelper::applyFilters($query, $filters);
        $sortOrder = $filters['sort'] ?? 'desc';
        QueryFilterHelper::applySorting($query, $filters, 'created_at', $sortOrder);

        // kembalikan data dengan pagination
        return $query->paginate($perPage);
    }

    /**
     * ambil mentor berdasarkan id
     */
    public function show(mixed $id): mixed
    {
        return $this->model->with(['user', 'divisi'])->find($id);
    }

    /**
     * simpan data mentor baru
     */
    public function store(array $data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * update data mentor berdasarkan id
     */
    public function update(mixed $id, array $data): mixed
    {
        $mentor = $this->show($id);

        if (!$mentor) {
            return false;
        }

        $mentor->update($data);

        return $mentor; 
    }

    /**
     * hapus mentor berdasarkan id
     */
    public function delete(mixed $id): mixed
    {
        return $this->show($id)->delete();
    }

    /**
     * cari mentor berdasarkan id dan id_cabang
     */
    public function findByIdCabang(string $mentorId, string $cabangId): mixed
    {
        return $this->model->with(['user', 'divisi'])
            ->where('id', $mentorId)
            ->where('id_cabang', $cabangId)
            ->first();
    }

    public function handleSearch($query, $search)
    {
        // definisikan relasi dan kolom yang akan di search
        $relations = [
            'user' => ['nama', 'email'],
            'divisi' => ['nama']
        ];

        // jika search kosong, kembalikan query tanpa modifikasi
        if (empty($search)) {
            return $query;
        }

        $query->where('deskripsi', 'like', "%{$search}%") // mencari berdasarkan deskripsi
            ->orWhere(function ($q) use ($search, $relations) {
                // mencari berdasarkan relasi user dan divisi
                foreach ($relations as $relation => $columns) {
                    $q->orWhereRelation($relation, function ($r) use ($columns, $search) {
                        $r->whereAny($columns, 'like', "%{$search}%");
                    });
                }
            });
    }
}