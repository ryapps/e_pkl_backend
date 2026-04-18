<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'nama' => $this->faker->sentence(3),
            'status' => $this->faker->randomElement(['pending', 'complete']),
            'deskripsi' => $this->faker->paragraph(),
            'mulai' => now()->subWeeks(2),
            'selesai' => now()->addWeeks(2),
        ];
    }
}
