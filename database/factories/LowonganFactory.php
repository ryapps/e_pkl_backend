<?php

namespace Database\Factories;

use App\Models\Lowongan;
use App\Models\Cabang;
use App\Models\Perusahaan;
use App\Models\Divisi;
use Illuminate\Database\Eloquent\Factories\Factory;

class LowonganFactory extends Factory
{
    protected $model = Lowongan::class;

    public function definition(): array
    {
        // ambil id existing
        $idCabang = Cabang::inRandomOrder()->value('id');
        $idPerusahaan = Perusahaan::inRandomOrder()->value('id');
        $idDivisi = Divisi::inRandomOrder()->value('id');

        // jika relasi kosong (tidak ada data), hentikan seeding
        if (!$idCabang || !$idPerusahaan || !$idDivisi) {
            throw new \Exception("Relasi Lowongan kosong. Pastikan cabang, perusahaan, dan divisi sudah di-seed.");
        }

        $mulai = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $selesai = (clone $mulai)->modify('+3 months');

        return [
            'id_cabang'        => $idCabang,
            'id_perusahaan'    => $idPerusahaan,
            'id_divisi'        => $idDivisi,

            'tanggal_mulai'    => $mulai,
            'tanggal_selesai'  => $selesai,

            'max_kuota'        => $this->faker->numberBetween(1, 10),
            'requirement'      => $this->faker->paragraph,
            'jobdesc'          => $this->faker->paragraph,
            'status'           => 1,
        ];
    }
}
