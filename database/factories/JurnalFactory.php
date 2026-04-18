<?php

namespace Database\Factories;

use App\Models\Jurnal;
use Illuminate\Database\Eloquent\Factories\Factory;

class JurnalFactory extends Factory
{
    protected $model = Jurnal::class;

    public function definition(): array
    {
        return [
            'judul' => $this->faker->sentence,
            'deskripsi' => $this->faker->paragraph,
            'bukti' => $this->faker->imageUrl(200,200),
            'tanggal' => now()->subDays(rand(1, 30)),
        ];
    }
}
