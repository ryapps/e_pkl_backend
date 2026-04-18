<?php

namespace Database\Factories;

use App\Models\Mentor;
use App\Models\User;
use App\Models\Divisi;
use App\Models\Cabang;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MentorFactory extends Factory
{
    protected $model = Mentor::class;

    public function definition(): array
    {
        return [
            'id' => Str::uuid(),

            // relasi ke user (buat user baru)
            'id_user' => User::factory(),

            // ambil divisi random, kalau belum ada buat baru
            'id_divisi' => Divisi::query()->inRandomOrder()->value('id') 
                ?? Divisi::factory(),

            // ambil cabang random, kalau belum ada buat baru
            'id_cabang' => Cabang::query()->inRandomOrder()->value('id') 
                ?? Cabang::factory(),

            'deskripsi' => $this->faker->sentence(),
        ];
    }
}
