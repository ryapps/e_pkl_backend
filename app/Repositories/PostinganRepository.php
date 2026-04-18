<?php

namespace App\Repositories;

use App\Models\Tag;
use App\Models\Postingan;
use App\Helpers\QueryFilterHelper;
use App\Helpers\TagByNameHelper;
use App\Http\Handlers\PostinganHandler;
use App\Repositories\BaseRepository;
use App\Interfaces\PostinganInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class PostinganRepository extends BaseRepository implements PostinganInterface
{
    protected $helper;

    public function __construct(Postingan $model, TagByNameHelper $helper)
    {
        $this->model = $model;
        $this->helper = $helper;
    }
    public function getAll(): Collection
    {
        return Postingan::with(['tags', 'foto'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();
    }

    public function baseQuery(?string $from, ?string $to, ?string $tag)
    {
        $q = Postingan::query()->with(['tags', 'foto'])->orderByDesc('published_at')->orderByDesc('id');

        if ($from) $q->whereDate('published_at', '>=', $from);
        if ($to)   $q->whereDate('published_at', '<=', $to);

        if ($tag) {
            $q->whereHas('tags', function ($qq) use ($tag) {
                $qq->where('nama', $tag);
            });
        }
        return $q;
    }

    public function getFiltered(?string $from, ?string $to, ?string $tag, int $offset, int $limit): Collection
    {
        return $this->baseQuery($from, $to, $tag)
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    public function getWithFIlters(array $filters = [], int $perPage = 10)
    {
        $query = $this->model->newQuery()->with(['tags', 'foto']);



        $searchColumns = ['judul', 'published_at'];
        $filters['search_relations'] = [
            'tags' => ['name'],
        ];
        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    public function countFiltered(?string $from, ?string $to, ?string $tag): int
    {
        return $this->baseQuery($from, $to, $tag)->count();
    }

    public function show(mixed $id): ?Postingan
    {
        return Postingan::with(['tags', 'foto'])->findOrFail($id);
    }

    public function store(array $data): ?Postingan
    {
        $tags = collect($data['tags'] ?? [])
            ->flatten(10) // pastikan tidak ada nested array
            ->filter(fn($v) => is_string($v) && trim($v) !== '') // hanya string non-empty
            ->values()
            ->all();

        unset($data['tags']);

        $post = Postingan::create($data);

        if (!empty($tags)) {
            $post->tags()->sync($tags);
        }

        return $post->load(['tags', 'foto']);
    }

    public function update($id, array $data): Postingan
    {
        $post = Postingan::findOrFail($id);

        $tags = array_key_exists('tags', $data)
            ? collect($data['tags'])
            ->filter(fn($v) => is_string($v) && trim($v) !== '')
            ->values()
            ->all()
            : null;

        unset($data['tags']);

        if (!empty($data)) {
            $post->update($data);
        }

        if (!is_null($tags)) {
            $post->tags()->sync($tags);
        }

        return $post->load(['tags', 'foto']);
    }

    public function delete(mixed $id): mixed
    {
        return $this->model->findOrFail($id)->delete();
    }


    public function getVisibleForRole(string $role): Collection
    {
        return Postingan::query()
            ->with(['tags', 'foto'])
            ->when(
                $role === 'peserta',
                fn($q) =>
                $q->whereIn('visibility', ['umum', 'peserta'])
            )
            ->when(
                $role === 'mentor',
                fn($q) =>
                $q->whereIn('visibility', ['umum', 'mentor'])
            )
            ->when(
                $role === 'cabang',
                fn($q) =>
                $q->whereIn('visibility', ['umum', 'peserta', 'mentor'])
            )
            ->when(
                $role === 'superadmin',
                fn($q) =>
                $q
            )
            ->orderByDesc('published_at')
            ->get();
    }
}
