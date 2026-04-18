<?php

namespace App\Repositories;

use App\Models\Izin;
use App\Models\Magang;
use App\Helpers\QueryFilterHelper;
use App\Helpers\ApprovalSearchHelper;
use App\Interfaces\ApprovalInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ApprovalRepository implements ApprovalInterface
{
    public function getApprovalDaftar($filters, $scope): LengthAwarePaginator
    {
        $query = Magang::with([
            'peserta:id,id_user,sekolah,jurusan',
            'peserta.user:id,nama,email',
            'peserta.foto',
            'lowongan:id,nama'
        ]);

        if ($scope['type'] === 'perusahaan') {

        $query->whereHas('lowongan', function ($q) use ($scope) {
            $q->where('id_perusahaan', $scope['perusahaan_id'])
              ->whereNull('id_cabang'); 
        });
    }

    elseif ($scope['type'] === 'cabang') {

        $query->whereHas('lowongan', function ($q) use ($scope) {
            $q->where('id_cabang', $scope['cabang_id']); 
        });
    }

        return ApprovalSearchHelper::applyDaftar(
        $query,
        $filters['search'] ?? null,
        $filters['sort_by'] ?? null,
        $filters['sort_direction'] ?? 'desc',
        $filters['per_page'] ?? 10,
        $filters['date_from'] ?? null,
        $filters['date_to'] ?? null,
        $filters['mulai_from'] ?? null,
        $filters['selesai_to'] ?? null,
        $filters['status'] ?? null
    );
    }

    public function handleSearch($query, $search)
    {
        // jika search kosong, kembalikan query tanpa modifikasi
        if (empty($search)) {
            return $query;
        }

        $query->Where(function ($q) use ($search) {
            // mencari berdasarkan relasi user
            $q->orWhereRelation('peserta.user', function ($r) use ($search) {
                $r->whereAny(['nama', 'email'], 'like', "%{$search}%");
            });
        });
    }

    public function getApprovalIzin(): LengthAwarePaginator
    {
        $query = Izin::with([
            'peserta' => function ($q) {
                $q->select('id', 'id_user', 'sekolah', 'jurusan')
                    ->with([
                        'user' => fn($u) => $u->select('id', 'nama', 'email'),
                        'foto'
                    ]);
            }
        ]);

        return ApprovalSearchHelper::applyIzin(
            $query,
            request('search'),
            request('sort'),
            request('order', 'desc'),
            10,
            request('startDate'),
            request('endDate'),
            request('status')
        );
    }

    public function getDetailApproval($id)
    {
        return Magang::with([
            'peserta' => function ($q) {
                $q->select('id', 'id_user', 'sekolah', 'jurusan', 'alamat', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'nisn')
                    ->with([
                        'user' => fn($u) => $u->select('id', 'nama', 'email', 'telepon', 'avatar'),
                        'foto' => fn($p) => $p->select('id', 'id_referensi', 'path', 'type') // -> Profil
                    ]);
            },
            'foto' => fn($b) => $b->select('id', 'id_referensi', 'path', 'type'), // -> Berkas
            'lowongan' => fn($l) => $l->select('id', 'nama')
        ])->find($id);
    }
}
