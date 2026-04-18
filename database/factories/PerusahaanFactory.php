<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Perusahaan>
 */
class PerusahaanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            
            'id_user' => User::factory(),
            // 'nama' => $this->faker->company(),
            // 'telepon' => $this->faker->phoneNumber(),
            'nama_penanggung_jawab' => $this->faker->name(),
            'nomor_penanggung_jawab' => $this->faker->phoneNumber(),
            'jabatan_penanggung_jawab' => $this->faker->jobTitle(),
            'email_penanggung_jawab' => $this->faker->unique()->safeEmail(),
            'tanggal_berdiri' => $this->faker->date(),
            'deskripsi' => $this->faker->sentence(),
            'provinsi' => $this->faker->state(),
            'kota' => $this->faker->city(),
            'kecamatan' => $this->faker->word(),
            'alamat' => $this->faker->address(),
            'kode_pos' => $this->faker->postcode(),
            'website' => $this->faker->url(),
            'legalitas_perusahaan' => $this->faker->randomElement(['PT', 'CV', 'UD', 'Firma']),
            'npwp_perusahaan' => $this->faker->numerify('##.###.###.#-###.###'),
            'profil_background' => $this->faker->imageUrl(1200, 400, 'business'),
            'is_premium' => false,
            'is_active' => true,
            'cabang_limit' => 5,
        ];
    }
}