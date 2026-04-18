<?php

namespace Database\Factories;

use App\Models\Perusahaan;
use App\Models\Sekolah;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SekolahFactory extends Factory
{
    protected $model = Sekolah::class;

    public function definition(): array
    {
        return [
            'id'              => Str::uuid(),
            'id_perusahaan'   => Perusahaan::inRandomOrder()->value('id'),
            'nama'            => $this->faker->company,
            'alamat'          => $this->faker->address,
            'telepon'         => $this->faker->phoneNumber,
            'jenis_institusi' => $this->faker->randomElement(['Sekolah', 'Universitas']),
            'created_at'      => now(),
            'updated_at'      => now(),
        ];
    }
}
