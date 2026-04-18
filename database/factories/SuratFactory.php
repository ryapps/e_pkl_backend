<?php

namespace Database\Factories;

use App\Models\Surat;
use App\Models\Peserta;
use App\Models\Cabang;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SuratFactory extends Factory
{
    protected $model = Surat::class;

    public function definition()
{
    $cabang = Cabang::inRandomOrder()->first();
    $pesertaId = Peserta::inRandomOrder()->value('id');

    return [
        'id_peserta' => $pesertaId, // ambil dari data peserta yang sudah ada
        'id_cabang' => $cabang?->id,
        'no_surat' => strtoupper(Str::random(8)),
        'jenis' => $this->faker->randomElement(['penerimaan', 'peringatan']),
        'keterangan_surat' => $this->faker->sentence(),
        'alasan' => $this->faker->sentence(),
        'file_path' => 'uploads/surat/example.pdf',
    ];
}
}
