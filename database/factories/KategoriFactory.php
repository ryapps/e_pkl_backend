<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kategori>
 */
class KategoriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid(),
            'nama' => 'Solo Projek', // default
        ];
    }

    public function soloProjek(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama' => 'Solo Projek',
        ]);
    }

    public function premini(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama' => 'Premini',
        ]);
    }

    public function bigProjek(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama' => 'Big Projek',
        ]);
    }

    public function realProjek(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama' => 'Real Projek',
        ]);
    }
}
