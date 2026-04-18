<?php

namespace App\Helpers;

use App\Models\Tag;

class TagByNameHelper
{
    // cari tag berdasarkan nama
    // buat jika belum ada
    // return id jika pivot
    public function syncTagsByName($tagNames): array
    {
        $ids = [];
        foreach ($tagNames as $name) {
            $tag = Tag::firstOrCreate(['nama' => $name]);
            $ids[] = $tag->id;
        }
        return $ids;
    }
}
