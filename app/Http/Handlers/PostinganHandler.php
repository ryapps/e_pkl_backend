<?php

namespace App\Http\Handlers;


use App\Interfaces\PostinganInterface;
use App\Models\Tag;
use App\Services\FotoService;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PostinganHandler
{
    private FotoService $foto;
    private PostinganInterface $posts;

    public function __construct(PostinganInterface $posts, FotoService $foto)
    {
        $this->foto = $foto;
        $this->posts = $posts;
    }

    public function listWithFilters(?string $from, ?string $to, ?string $tag, int $offset, int $limit): array
    {
        $data  = $this->posts->getFiltered($from, $to, $tag, $offset, $limit);
        $total = $this->posts->countFiltered($from, $to, $tag);

        return compact('data', 'total');
    }

    public function simpanPostingan(array $payload, bool $isUpdate = false, ?string $id = null)
    {
        $dataPost = [
            'judul'        => $payload['judul'] ?? null,
            'konten'       => $payload['konten'] ?? null,
            'published_at' => $payload['published_at'] ?? Carbon::now('Asia/Jakarta'),
        ];

        // Generate slug saat create atau jika judul diupdate
        if (isset($payload['judul'])) {
            $dataPost['slug'] = Str::slug($payload['judul']);
        }

        // ===== validasi tags =====
        $tags = $payload['tags'] ?? [];

        // Pastikan array
        if (!is_array($tags)) $tags = [];

        $tags = collect($tags)
            ->flatten(10)
            ->map(fn($v) => trim($v))
            ->filter(fn($v) => $v !== '' && preg_match('/^[0-9a-fA-F-]{36}$/', $v))
            ->unique()
            ->values()
            ->all();

        $validTagIds = Tag::whereIn('id', $tags)->pluck('id')->toArray();

        // ===== Panggil repository =====
        $post = $isUpdate
            ? $this->posts->update($id, array_merge($dataPost, ['tags' => $validTagIds]))
            : $this->posts->store(array_merge($dataPost, ['tags' => $validTagIds]));

        // ===== Upload foto & simpan ke kolom "foto" =====
        if (!empty($payload['foto_postingan'])) {
            $path = $payload['foto_postingan']->store("postingan/$post->id", 'public');

            $post->update([
                'foto' => $path
            ]);
        }

        return $post;
    }
}
