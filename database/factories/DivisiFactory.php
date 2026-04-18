<?php

namespace Database\Factories;

use App\Models\Cabang;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Divisi>
 */
class DivisiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Hapus ID, biar auto generate
            'id_cabang' => Cabang::inRandomOrder()->first()?->id ?? Cabang::factory(),
            'nama' => $this->faker->company(),
            'foto_cover' => $this->faker->imageUrl(800, 400, 'business', true),
            'tgl' => $this->faker->date(),
        ];
    }

    /**
     * Set divisi untuk kategori tertentu.
     */
    // public function forKategori(Kategori $kategori): static
    // {
    //     return $this->state(fn(array $attributes) => [
    //         'id_kategori' => $kategori->id,
    //     ]);
    // }
}