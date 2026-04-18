<?php

namespace Database\Factories;

use App\Models\Cabang;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cabang>
 */
class CabangFactory extends Factory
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
            'id_user' => User::factory(),
            'id_perusahaan' => Perusahaan::factory(),
            // 'telepon' => $this->faker->numerify('021########'), 
            'nama' => $this->faker->company(),
            'bidang_usaha' => $this->faker->randomElement([
                'Teknologi Informasi',
                'Perdagangan',
                'Manufaktur',
                'Jasa Konsultan',
                'Pendidikan',
                'Kesehatan',
                'Konstruksi',
                'Transportasi',
                'Perhotelan',
                'F&B (Food and Beverage)'
            ]),
            'provinsi' => $this->faker->randomElement([
                'DKI Jakarta',
                'Jawa Barat',
                'Jawa Tengah',
                'Jawa Timur',
                'Banten',
                'Sumatera Utara',
                'Bali'
            ]),
            'kota' => $this->faker->city(),
            'alamat' => $this->faker->address(),
            // 'email' => $this->faker->unique()->companyEmail(),
            // 'created_at' akan otomatis oleh Laravel, ga perlu di factory
        ];
    }

    /**
     * Create cabang with associated user.
     */
    public function withUser(): static
    {
        return $this->afterCreating(function (Cabang $cabang) {
            $user = User::factory()->create([
                'nama' => 'User ' . $cabang->nama,
                'email' => Str::slug($cabang->nama) . '@cabang.test',
                'id_cabang_aktif' => $cabang->id, // Set cabang aktif
            ]);

            $user->assignRole('cabang');
        });
    }

    /**
     * Set cabang untuk perusahaan tertentu.
     */
    public function forPerusahaan(Perusahaan $perusahaan): static
    {
        return $this->state(fn(array $attributes) => [
            'id_perusahaan' => $perusahaan->id,
        ]);
    }

    /**
     * Cabang tanpa perusahaan (standalone).
     */
    public function standalone(): static
    {
        return $this->state(fn(array $attributes) => [
            'id_perusahaan' => null,
        ]);
    }

    /**
     * Cabang dengan bidang usaha spesifik.
     */
    public function withBidangUsaha(string $bidangUsaha): static
    {
        return $this->state(fn(array $attributes) => [
            'bidang_usaha' => $bidangUsaha,
        ]);
    }
}