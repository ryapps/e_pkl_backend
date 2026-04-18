<?php

namespace Database\Factories;

use App\Models\Peserta;
use App\Models\Lowongan;
use App\Models\Mentor;
use App\Models\Divisi;
use App\Models\Perusahaan;
use Illuminate\Database\Eloquent\Factories\Factory;

class MagangFactory extends Factory
{
    public function definition()
    {
        $mulai = $this->faker->dateTimeBetween('-2 months', 'now');
        $selesai = (clone $mulai)->modify('+3 months');

        return [
            'id_peserta'     => Peserta::inRandomOrder()->value('id'),
            'id_lowongan'    => Lowongan::inRandomOrder()->value('id'),
            'id_mentor'      => Mentor::inRandomOrder()->value('id'),
            'id_divisi'      => Divisi::inRandomOrder()->value('id'),
            'id_perusahaan'  => Perusahaan::inRandomOrder()->value('id'),

            'status'         => $this->faker->randomElement(['menunggu', 'diterima', 'ditolak']),
            'mulai'          => $mulai,
            'selesai'        => $selesai,
            'status_magang'  => $this->faker->randomElement(['online', 'offline']),
        ];
    }
}