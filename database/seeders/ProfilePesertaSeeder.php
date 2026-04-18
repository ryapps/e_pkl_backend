<?php
namespace Database\Seeders;

use App\Models\Foto;
use App\Models\Rfid;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Divisi;
use App\Models\Jurnal;

use App\Models\Magang;
use App\Models\Mentor;
use App\Models\Peserta;
use App\Models\Project;
use App\Models\Kategori;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProfilePesertaSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // 1. User perusahaan
            $userPerusahaan = User::factory()->create();
            $userPerusahaan->assignRole('perusahaan');

            $perusahaan = Perusahaan::factory()
                ->for($userPerusahaan, 'user')
                ->create();

            // 2. Cabang
            $cabang = Cabang::factory()
                ->for($perusahaan)
                ->for($userPerusahaan, 'user')
                ->create();

            // 3. Divisi
            $divisi = Divisi::factory()
                ->for($cabang)
                // ->for($perusahaan)
                ->create();

            // 4. User mentor + mentor
            $userMentor = User::factory()->create();
            $userMentor->assignRole('mentor');

            $mentor = Mentor::factory()
                ->for($userMentor)
                ->for($divisi)
                ->for($cabang)
                ->create();

            // 5. User peserta + peserta (ROOT)
            $userPeserta = User::factory()->create();
            $userPeserta->assignRole('peserta');

            $peserta = Peserta::factory()
                ->for($userPeserta)
                ->for($divisi)
                ->for($cabang)
                ->create();

            // membuat lowongan 
            $lowongan = Lowongan::factory()->create([
                'id_perusahaan' => $perusahaan->id,
                'id_cabang'     => $cabang->id,
                'id_divisi'     => $divisi->id,
            ]);

            // 6. Magang aktif (penting untuk profile)
            Magang::factory()->create([
                'id_lowongan' => $lowongan->id,
                'id_peserta' => $peserta->id,
                'id_mentor' => $mentor->id,
                'id_divisi' => $divisi->id,
                'id_perusahaan' => $perusahaan->id,
                'status' => 'diterima',
            ]);

            // 7. Jurnal
            Jurnal::factory(10)->create([
                'id_peserta' => $peserta->id,
                'id_cabang' => $cabang->id,
                'id_perusahaan' => $perusahaan->id,
            ]);

            $kategoriProyek = Kategori::factory()->create();

            // 8. Project
            Project::factory(3)->create([
                'id_peserta' => $peserta->id,
                'id_cabang' => $cabang->id,
                'id_kategori_proyek' => $kategoriProyek->id,
            ]);

            // 9. RFID
            Rfid::factory()->create([
                'id_peserta' => $peserta->id,
            ]);
        });
    }
}
