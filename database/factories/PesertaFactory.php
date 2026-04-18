<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Cabang;
use App\Models\Divisi;
use App\Models\Mentor;
use App\Models\Perusahaan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Factories\Factory;

class PesertaFactory extends Factory
{
    public function definition(): array
    {
        // Cek apakah data yang dibutuhkan ada
        $mentorCount = Mentor::count();
        $cabangCount = Cabang::count();
        $perusahaanCount = Perusahaan::count();

        Log::info('PesertaFactory Check', [
            'mentor_count' => $mentorCount,
            'cabang_count' => $cabangCount,
            'perusahaan_count' => $perusahaanCount,
        ]);

        // Validasi data yang dibutuhkan
        if ($mentorCount === 0) {
            throw new \Exception('Tidak ada data mentor. Jalankan MentorSeeder terlebih dahulu.');
        }

        if ($cabangCount === 0) {
            throw new \Exception('Tidak ada data cabang. Jalankan CabangSeeder terlebih dahulu.');
        }

        if ($perusahaanCount === 0) {
            throw new \Exception('Tidak ada data perusahaan. Jalankan PerusahaanSeeder terlebih dahulu.');
        }

        $mentor = Mentor::inRandomOrder()->first();
        $cabang = Cabang::inRandomOrder()->first();
        $perusahaan = Perusahaan::inRandomOrder()->first();

        Log::info('PesertaFactory Selected Data', [
            'mentor_id' => $mentor->id,
            'cabang_id' => $cabang->id,
            'perusahaan_id' => $perusahaan->id,
        ]);

        return [
            'id_user' => User::factory(),
            'id_mentor' => $mentor->id,
            'nama' => $this->faker->name(),
            'jurusan' => $this->faker->randomElement([
                'Teknik Informatika',
                'Akuntansi',
                'Administrasi Perkantoran',
                'RPL',
                'TKJ',
            ]),
            'sekolah' => $this->faker->company() . ' School',
            'nomor_identitas' => $this->faker->unique()->numerify('########'),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->date(),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'alamat' => $this->faker->address(),
            'id_cabang' => $cabang->id,
            'id_perusahaan' => $perusahaan->id,
        ];
    }
}