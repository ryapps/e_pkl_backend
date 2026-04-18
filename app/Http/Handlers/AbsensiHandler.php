<?php

namespace App\Http\Handlers;

use Carbon\Carbon;
use App\Models\Absensi;
use App\Models\JamKantor;
use App\Models\SesiPeserta;
use App\Models\Kehadiran;
use App\Interfaces\AbsensiInterface;
use App\Interfaces\KehadiranInterface;
use App\Helpers\AbsensiFilterHelper;
use App\Helpers\QueryFilterHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AbsensiHandler
{
    public function __construct(
        private AbsensiInterface $absensiInterface,
        private KehadiranInterface $kehadiranInterface
    ) {}

    /**
     * Unified Record Absensi - Masuk, Istirahat, Kembali, Pulang
     * POST /api/absensi/record
     */
    public function recordAbsensi(array $data)
    {
        return DB::transaction(function () use ($data) {
            try {
                $tipe = $data['tipe'];
                $idPeserta = trim($data['id_peserta'] ?? '');
                $jam = trim($data['jam'] ?? '');
                $tanggal = trim($data['tanggal'] ?? now()->format('Y-m-d'));
                $metode = $data['metode'] ?? null;

                Log::info('recordAbsensi Start', [
                    'tipe' => $tipe,
                    'idPeserta' => $idPeserta,
                    'jam' => $jam,
                    'tanggal' => $tanggal,
                    'metode' => $metode,
                ]);

                // 1. Ambil sesi peserta (simplified query)
                $sesiPeserta = SesiPeserta::where('peserta_id', $idPeserta)->first();

                if (!$sesiPeserta) {
                    throw new \Exception('Peserta belum terdaftar di sesi manapun');
                }

                $idSesi = $sesiPeserta->sesi_id;
                $sesi = \App\Models\Sesi::find($idSesi);
                $peserta = \App\Models\Peserta::with('user')->find($idPeserta);

                if (!$sesi || !$peserta) {
                    throw new \Exception('Sesi atau Peserta tidak ditemukan');
                }

                // 2. Day mapping
                $hariMapping = [
                    'Monday' => 'senin',
                    'Tuesday' => 'selasa',
                    'Wednesday' => 'rabu',
                    'Thursday' => 'kamis',
                    'Friday' => 'jumat',
                    'Saturday' => 'sabtu',
                    'Sunday' => 'minggu',
                ];
                $dayName = Carbon::parse($tanggal)->format('l');
                $hari = $hariMapping[$dayName] ?? null;

                if (!$hari) {
                    throw new \Exception('Format hari tidak valid: ' . $dayName);
                }

                // 3. Ambil jam kantor
                $jamKantor = JamKantor::where('id_sesi', $idSesi)
                    ->where('hari', $hari)
                    ->first();

                if (!$jamKantor) {
                    throw new \Exception("Jam kantor tidak ditemukan untuk sesi dan hari tersebut");
                }

                // 4. Format jam input (HH:MM → HH:MM:SS)
                $jamFormatted = strpos($jam, ':') && substr_count($jam, ':') === 1 
                    ? $jam . ':00' 
                    : $jam;

                // 5. Routing berdasarkan tipe
                switch ($tipe) {
                    case 'masuk':
                        return $this->recordMasuk($idPeserta, $idSesi, $tanggal, $jamFormatted, $jamKantor, $metode, $sesi, $peserta);
                    case 'istirahat':
                        return $this->recordIstirahat($idPeserta, $tanggal, $jamFormatted);
                    case 'kembali':
                        return $this->recordKembali($idPeserta, $idSesi, $tanggal, $jamFormatted, $jamKantor, $metode, $sesi, $peserta);
                    case 'pulang':
                        return $this->recordPulang($idPeserta, $tanggal, $jamFormatted);
                    default:
                        throw new \Exception('Tipe absensi tidak valid');
                }
            } catch (\Exception $e) {
                Log::error('recordAbsensi error', ['error' => $e->getMessage()]);
                throw $e;
            }
        });
    }

    private function recordMasuk($idPeserta, $idSesi, $tanggal, $jamFormatted, $jamKantor, $metode, $sesi, $peserta)
    {
        // Cek apakah sudah ada record masuk
        $existing = Absensi::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->first();

        if ($existing) {
            throw new \Exception('Peserta sudah melakukan absensi masuk pada tanggal ini');
        }

        // Parse time
        $jamMasukTime = Carbon::createFromFormat('H:i:s', $jamFormatted);
        $jamKantorTime = Carbon::createFromFormat('H:i:s', $jamKantor->masuk);
        $statusKehadiran = $jamMasukTime <= $jamKantorTime ? 1 : 0; // 1=hadir, 0=terlambat
        $statusMasuk = $jamMasukTime <= $jamKantorTime ? 'hadir' : 'terlambat';

        // Create Absensi
        $absensi = Absensi::create([
            'id_peserta' => $idPeserta,
            'id_sesi' => $idSesi,
            'tanggal' => $tanggal,
            'jam_masuk_real' => $jamFormatted,
            'jam_istirahat_real' => null,
            'jam_kembali_real' => null,
            'jam_pulang_real' => null,
            'tipe_absensi' => 'masuk',
            'status_masuk' => $statusMasuk,
        ]);

        // Create Kehadiran
        Kehadiran::create([
            'id_peserta' => $idPeserta,
            'id_absensi' => $absensi->id,
            'tanggal' => $tanggal,
            'jam_masuk' => $jamFormatted,
            'metode' => $metode,
            'status_kehadiran' => $statusKehadiran,
        ]);

        Log::info('recordMasuk success', [
            'id_absensi' => $absensi->id,
            'status' => $statusMasuk,
        ]);

        return [
            'id' => $absensi->id,
            'id_peserta' => $idPeserta,
            'nama_peserta' => $peserta->user->nama ?? 'N/A',
            'id_sesi' => $idSesi,
            'nama_sesi' => $sesi->nama,
            'tanggal' => $tanggal,
            'tipe' => 'masuk',
            'status' => $statusMasuk,
            'jam_real' => $jamFormatted,
            'jam_kantor' => $jamKantor->masuk,
        ];
    }

    private function recordIstirahat($idPeserta, $tanggal, $jamFormatted)
    {
        // Update Absensi yang sudah ada
        $absensi = Absensi::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->first();

        if (!$absensi) {
            throw new \Exception('Peserta belum melakukan absensi masuk pada tanggal ini');
        }

        // Check jam_istirahat_real belum ada (prevent duplicate)
        if ($absensi->jam_istirahat_real) {
            throw new \Exception('Peserta sudah melakukan absensi istirahat pada tanggal ini');
        }

        $absensi->update([
            'jam_istirahat_real' => $jamFormatted,
        ]);

        // Update Kehadiran
        Kehadiran::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->update([
                'jam_istirahat' => $jamFormatted,
            ]);

        Log::info('recordIstirahat success', [
            'id_absensi' => $absensi->id,
            'jam_istirahat' => $jamFormatted,
        ]);

        return [
            'id' => $absensi->id,
            'id_peserta' => $idPeserta,
            'tanggal' => $tanggal,
            'tipe' => 'istirahat',
            'jam_istirahat' => $jamFormatted,
            'message' => 'Absensi istirahat berhasil dicatat',
        ];
    }

    private function recordKembali($idPeserta, $idSesi, $tanggal, $jamFormatted, $jamKantor, $metode, $sesi, $peserta)
    {
        // Check Absensi masuk exist
        $absensi = Absensi::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->first();

        if (!$absensi) {
            throw new \Exception('Peserta belum melakukan absensi masuk pada tanggal ini');
        }

        // Check jam_kembali_real belum ada
        if ($absensi->jam_kembali_real) {
            throw new \Exception('Peserta sudah melakukan absensi kembali pada tanggal ini');
        }

        // Check waktu istirahat
        $jamIstirahat = $jamKantor->istirahat;
        if (!$jamIstirahat) {
            throw new \Exception("Waktu istirahat tidak ditetapkan untuk sesi ini");
        }

        // Parse time
        $jamKembaliTime = Carbon::createFromFormat('H:i:s', $jamFormatted);
        $jamIstirahatTime = Carbon::createFromFormat('H:i:s', $jamIstirahat);
        
        // Batas minimum kembali: istirahat + 30 menit
        $batasMinKembali = $jamIstirahatTime->copy()->addMinutes(30);
        
        // Validasi: jika masih dalam waktu istirahat, tolak
        if ($jamKembaliTime < $batasMinKembali) {
            $batasMinFormatted = $batasMinKembali->format('H:i:s');
            throw new \Exception("Peserta masih dalam waktu istirahat. Absensi kembali hanya diperbolehkan mulai pukul {$batasMinFormatted}");
        }

        // Batas tepat waktu kembali
        $jamKembaliKantor = $jamKantor->kembali;
        if (!$jamKembaliKantor) {
            throw new \Exception("Waktu batas kembali tidak ditetapkan untuk sesi ini");
        }

        $jamKembaliKantorTime = Carbon::createFromFormat('H:i:s', $jamKembaliKantor);
        $statusKembali = $jamKembaliTime <= $jamKembaliKantorTime ? 'hadir' : 'terlambat';

        // Update Absensi
        $absensi->update([
            'jam_kembali_real' => $jamFormatted,
            'status_kembali' => $statusKembali,
        ]);

        // Update Kehadiran
        Kehadiran::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->update([
                'jam_kembali' => $jamFormatted,
            ]);

        Log::info('recordKembali success', [
            'id_absensi' => $absensi->id,
            'status' => $statusKembali,
            'batas_min_kembali' => $batasMinKembali->format('H:i:s'),
            'batas_tepat_waktu' => $jamKembaliKantor,
        ]);

        return [
            'id' => $absensi->id,
            'id_peserta' => $idPeserta,
            'nama_peserta' => $peserta->user->nama ?? 'N/A',
            'id_sesi' => $idSesi,
            'nama_sesi' => $sesi->nama,
            'tanggal' => $tanggal,
            'tipe' => 'kembali',
            'status' => $statusKembali,
            'jam_real' => $jamFormatted,
            'batas_min_kembali' => $batasMinKembali->format('H:i:s'),
            'batas_tepat_waktu' => $jamKembaliKantor,
        ];
    }

    private function recordPulang($idPeserta, $tanggal, $jamFormatted)
    {
        // Check Absensi masuk exist
        $absensi = Absensi::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->first();

        if (!$absensi) {
            throw new \Exception('Peserta belum melakukan absensi masuk pada tanggal ini');
        }

        // Check jam_pulang_real belum ada
        if ($absensi->jam_pulang_real) {
            throw new \Exception('Peserta sudah melakukan absensi pulang pada tanggal ini');
        }

        // Update Absensi
        $absensi->update([
            'jam_pulang_real' => $jamFormatted,
        ]);

        // Update Kehadiran
        Kehadiran::where('id_peserta', $idPeserta)
            ->where('tanggal', $tanggal)
            ->update([
                'jam_pulang' => $jamFormatted,
            ]);

        Log::info('recordPulang success', [
            'id_absensi' => $absensi->id,
            'jam_pulang' => $jamFormatted,
        ]);

        return [
            'id' => $absensi->id,
            'id_peserta' => $idPeserta,
            'tanggal' => $tanggal,
            'tipe' => 'pulang',
            'jam_pulang' => $jamFormatted,
            'message' => 'Absensi pulang berhasil dicatat',
        ];
    }

    public function getAbsensi($filters, $perPage)
    {
        // pengambilan rekap & data absensi dari interface
        $rekapToday = $this->absensiInterface->rekapToday();
        $rekapTotal = $this->absensiInterface->rekapTotal();
        $dataAbsensi = $this->kehadiranInterface->getAllKehadiran($filters, $perPage);

        // mengembalikan data
        return [
            'rekap_today' => $rekapToday,
            'rekap_all'   => $rekapTotal,
            'data_absensi'  => $dataAbsensi,
        ];
    }

    /**
     * Get List Absensi - untuk cabang & perusahaan (sama)
     * Keduanya bisa lihat semua data dengan filtering tanggal, search, status, pagination
     * 
     * AUTO-CREATE ALPHA: Jika ada peserta tidak punya record untuk tanggal yang di-query,
     * langsung auto-create alpha record on-demand
     */
    public function getListAbsensi(array $filters = [], int $perPage = 10)
    {
        // AUTO-CREATE ALPHA: Ensure semua peserta punya record untuk tanggal yang di-query
        $this->ensureAlphaRecordsForDates($filters);

        // Base query untuk kehadiran
        $query = Kehadiran::with([
            'peserta',
            'peserta.user',
            'absensi',
        ]);

        // Apply filters (date_from, date_to, search, status)
        $searchColumn = ['peserta.user.nama', 'metode'];
        $query = AbsensiFilterHelper::apply($query, $filters, $searchColumn);
        $query = QueryFilterHelper::applySorting($query, $filters, 'tanggal', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Auto-create ALPHA records untuk peserta yang tidak punya record pada tanggal query
     * 
     * Logic: 
     * - Ambil date_from, date_to dari filters (atau default = hari ini)
     * - Loop setiap hari dalam range
     * - Untuk setiap hari: ambil semua peserta aktif
     * - Jika peserta tidak ada record hari itu → create ALPHA on-the-fly
     */
    private function ensureAlphaRecordsForDates(array $filters = []): void
    {
        try {
            // 1. Tentukan date range
            $dateFrom = $filters['date_from'] ?? now()->format('Y-m-d');
            $dateTo = $filters['date_to'] ?? $dateFrom;

            $dateFromParsed = Carbon::parse($dateFrom);
            $dateToParsed = Carbon::parse($dateTo);

            // 2. Ambil semua peserta aktif
            $activePeserta = SesiPeserta::with('peserta', 'sesi')->get();

            if ($activePeserta->isEmpty()) {
                return;
            }

            // 3. Loop setiap hari dalam range
            $currentDate = $dateFromParsed->copy();
            while ($currentDate <= $dateToParsed) {
                $tanggal = $currentDate->format('Y-m-d');

                // 4. Untuk setiap peserta: check apakah sudah ada record hari ini
                foreach ($activePeserta as $sesiPeserta) {
                    try {
                        $peserta = $sesiPeserta->peserta;
                        $sesi = $sesiPeserta->sesi;
                        $idPeserta = $peserta->id;
                        $idSesi = $sesi->id;

                        // Check apakah sudah ada kehadiran record
                        $existingKehadiran = Kehadiran::where('id_peserta', $idPeserta)
                            ->where('tanggal', $tanggal)
                            ->exists();

                        if (!$existingKehadiran) {
                            // Auto-create ALPHA record
                            $absensi = Absensi::create([
                                'id_peserta' => $idPeserta,
                                'id_sesi' => $idSesi,
                                'tanggal' => $tanggal,
                                'jam_masuk_real' => null,
                                'jam_istirahat_real' => null,
                                'jam_kembali_real' => null,
                                'jam_pulang_real' => null,
                                'tipe_absensi' => 'alpha',
                                'status_masuk' => 'alpha',
                            ]);

                            Kehadiran::create([
                                'id_peserta' => $idPeserta,
                                'id_absensi' => $absensi->id,
                                'tanggal' => $tanggal,
                                'jam_masuk' => null,
                                'jam_istirahat' => null,
                                'jam_kembali' => null,
                                'jam_pulang' => null,
                                'metode' => 'system',
                                'status_kehadiran' => 2, // 2 = ALPHA
                            ]);

                            Log::info('Auto-created alpha record on-demand', [
                                'id_peserta' => $idPeserta,
                                'peserta_nama' => $peserta->user?->nama,
                                'tanggal' => $tanggal,
                                'triggered_by' => 'getListAbsensi',
                            ]);
                        }
                    } catch (\Exception $e) {
                        Log::error('Error auto-creating alpha record', [
                            'id_peserta' => $idPeserta ?? 'unknown',
                            'tanggal' => $tanggal,
                            'error' => $e->getMessage(),
                        ]);
                        // Continue dengan peserta berikutnya
                        continue;
                    }
                }

                $currentDate->addDay();
            }
        } catch (\Exception $e) {
            Log::error('ensureAlphaRecordsForDates error', ['error' => $e->getMessage()]);
            // Jangan throw - continue dengan query, jangan block list response
        }
    }

    /**
     * Create Absensi Masuk dengan integrasi JamKantor
     * Logic:
     * - Ambil sesi peserta dari SesiPeserta
     * - Ambil jam kantor berdasarkan sesi dan hari
     * - Bandingkan jam masuk real dengan jam masuk dari jam kantor
     * - Status: HADIR (tepat waktu) atau TERLAMBAT
     */
    public function absensiMasuk(array $data)
    {
        return DB::transaction(function () use ($data) {
            try {
                Log::info('AbsensiMasuk Start', ['data' => $data]);
                
                $idPeserta = trim($data['id_peserta'] ?? '');
                $jamMasukReal = trim($data['jam_masuk_real'] ?? '');
                $tanggal = trim($data['tanggal'] ?? now()->format('Y-m-d'));
                
                Log::info('Parsed input', [
                    'idPeserta' => $idPeserta,
                    'jamMasukReal' => $jamMasukReal,
                    'tanggal' => $tanggal,
                ]);

                // 1. Ambil sesi peserta
                $sesiPeserta = SesiPeserta::where('peserta_id', $idPeserta)
                    ->with('sesi')
                    ->first();

                if (!$sesiPeserta) {
                    throw new \Exception('Peserta belum terdaftar di sesi manapun');
                }

                $sesi = $sesiPeserta->sesi;
                $idSesi = $sesi->id;
                
                Log::info('Found sesi', ['idSesi' => $idSesi]);

                // 2. Ambil jam kantor berdasarkan sesi dan hari
                $hariMapping = [
                    'Monday' => 'senin',
                    'Tuesday' => 'selasa',
                    'Wednesday' => 'rabu',
                    'Thursday' => 'kamis',
                    'Friday' => 'jumat',
                    'Saturday' => 'sabtu',
                    'Sunday' => 'minggu',
                ];
                $dayName = Carbon::parse($tanggal)->format('l');
                $hari = $hariMapping[$dayName] ?? null;

                Log::info('Day parsing', ['dayName' => $dayName, 'hari' => $hari]);

                if (!$hari) {
                    throw new \Exception('Format hari tidak valid: ' . $dayName);
                }

                $jamKantor = JamKantor::where('id_sesi', $idSesi)
                    ->where('hari', $hari)
                    ->first();

                if (!$jamKantor) {
                    throw new \Exception("Jam kantor tidak ditemukan untuk sesi dan hari tersebut");
                }

                Log::info('Found jamKantor', ['jamKantor' => $jamKantor->masuk]);

                // 3. Validasi status absensi
                try {
                    $jamMasukKantor = $jamKantor->masuk; // format HH:MM:SS
                    // Parse dengan format H:i:s karena database return format lengkap
                    $jamMasukReal_formatted = strpos($jamMasukReal, ':') && substr_count($jamMasukReal, ':') === 1 
                        ? $jamMasukReal . ':00' 
                        : $jamMasukReal;
                    
                    $jamMasukTime = Carbon::createFromFormat('H:i:s', $jamMasukReal_formatted);
                    $jamKantorTime = Carbon::createFromFormat('H:i:s', $jamMasukKantor);

                    Log::info('Time parsing success', [
                        'jamMasukTime' => $jamMasukTime->format('H:i:s'),
                        'jamKantorTime' => $jamKantorTime->format('H:i:s'),
                    ]);

                    $status = $jamMasukTime <= $jamKantorTime ? 'hadir' : 'terlambat';
                } catch (\Exception $e) {
                    Log::error('Time parsing error', [
                        'jamMasukReal' => $jamMasukReal,
                        'jamMasukReal_formatted' => $jamMasukReal_formatted ?? null,
                        'jamMasukKantor' => $jamMasukKantor,
                        'error' => $e->getMessage(),
                    ]);
                    throw $e;
                }

                // 4. Cek apakah sudah ada absensi pada tanggal yang sama
                $absensiExisting = Absensi::where([
                    'id_peserta' => $idPeserta,
                    'tanggal' => $tanggal,
                ])->first();

                if ($absensiExisting) {
                    throw new \Exception('Peserta sudah melakukan absensi masuk pada tanggal ini');
                }

                // 5. Create absensi masuk
                Log::info('Creating absensi', [
                    'id_peserta' => $idPeserta,
                    'id_sesi' => $idSesi,
                    'tanggal' => $tanggal,
                    'status' => $status,
                ]);

                $absensi = $this->absensiInterface->createAbsensiMasuk([
                    'id_peserta' => $idPeserta,
                    'id_sesi' => $idSesi,
                    'id_jam_kantor' => $jamKantor->id,
                    'tanggal' => $tanggal,
                    'status' => $status,
                    'jam_masuk_real' => $jamMasukReal,
                    'tipe_absensi' => 'masuk',
                ]);

                // 6. Create kehadiran record
                // Format sudah dilakukan di atas saat time parsing
                Log::info('Creating kehadiran', [
                    'jam_masuk' => $jamMasukReal_formatted,
                    'status_kehadiran' => ($status === 'hadir' ? 1 : 0),
                ]);

                $this->kehadiranInterface->create([
                    'id_peserta' => $idPeserta,
                    'id_absensi' => $absensi->id,
                    'tanggal' => $tanggal,
                    'metode' => $data['metode'] ?? 'online',
                    'status_kehadiran' => ($status === 'hadir' ? 1 : 0),
                    'jam_masuk' => $jamMasukReal_formatted,
                ]);

                Log::info('AbsensiMasuk Success');
                return $absensi->load(['sesi', 'jamKantor', 'peserta']);

            } catch (\Exception $e) {
                Log::error('AbsensiMasuk Error', [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]);
                throw $e;
            }
        });
    }

    /**
     * Create Absensi Pulang dengan integrasi JamKantor
     * Logic:
     * - Ambil absensi masuk pada tanggal yang sama
     * - Ambil jam kantor untuk validasi
     * - Record jam pulang real
     */
    public function absensiPulang(array $data)
    {
        return DB::transaction(function () use ($data) {
            $idPeserta = trim($data['id_peserta']);
            $jamPulangReal = trim($data['jam_pulang_real']); // format HH:MM
            $tanggal = trim($data['tanggal'] ?? now()->format('Y-m-d'));

            // 1. Ambil absensi masuk di tanggal yang sama
            $absensiMasuk = Absensi::where([
                'id_peserta' => $idPeserta,
                'tanggal' => $tanggal,
                'tipe_absensi' => 'masuk',
            ])->first();

            if (!$absensiMasuk) {
                throw new \Exception('Peserta belum melakukan absensi masuk pada tanggal ini');
            }

            $jamKantor = $absensiMasuk->jamKantor;

            if (!$jamKantor) {
                throw new \Exception('Jam kantor tidak ditemukan');
            }

            // 2. Validasi jam pulang
            // Peserta bisa absen pulang setelah jam pulang kantor dimulai
            $jamPulangKantor = $jamKantor->pulang; // format HH:MM:SS
            // Parse dengan format H:i:s karena database return format lengkap
            $jamPulangReal_formatted = strpos($jamPulangReal, ':') && substr_count($jamPulangReal, ':') === 1 
                ? $jamPulangReal . ':00' 
                : $jamPulangReal;
            
            $jamPulangTime = Carbon::createFromFormat('H:i:s', $jamPulangReal_formatted);
            $jamKantorTime = Carbon::createFromFormat('H:i:s', $jamPulangKantor);

            // Validasi: jam pulang harus >= jam pulang kantor atau dalam rentang tertentu
            if ($jamPulangTime < $jamKantorTime) {
                throw new \Exception('Peserta tidak boleh pulang sebelum jam pulang kantor');
            }

            // 3. Update absensi dengan jam pulang
            // Format sudah dilakukan di atas saat time parsing
            $absensiMasuk->update([
                'jam_pulang_real' => $jamPulangReal_formatted,
                'tipe_absensi' => 'masuk', // tetap masuk sebagai tipe utama
            ]);

            // 4. Update kehadiran dengan jam pulang
            $kehadiran = Kehadiran::where('id_absensi', $absensiMasuk->id)->first();
            if ($kehadiran) {
                $this->kehadiranInterface->update($kehadiran->id, [
                    'jam_pulang' => $jamPulangReal_formatted,
                ]);
            }

            return $absensiMasuk->fresh()->load(['sesi', 'jamKantor', 'peserta']);
        });
    }

    /**
     * Get status absensi peserta pada hari tertentu
     */
    public function getStatusAbsensi(string $idPeserta, string $tanggal)
    {
        $absensi = $this->absensiInterface->findByPesertaTanggal($idPeserta, $tanggal);

        if (!$absensi) {
            return null;
        }

        return [
            'id' => $absensi->id,
            'status_masuk' => $absensi->status,
            'jam_masuk_real' => $absensi->jam_masuk_real,
            'jam_pulang_real' => $absensi->jam_pulang_real,
            'sesi_nama' => $absensi->sesi->nama ?? null,
            'jam_kantor_masuk' => $absensi->jamKantor->masuk ?? null,
            'jam_kantor_pulang' => $absensi->jamKantor->pulang ?? null,
        ];
    }

    /**
     * Get List Absensi Peserta dengan integrasi JamKantor
     * Untuk tampilan list lengkap sesuai design dengan kolom:
     * Nama, Tanggal, Masuk, Kembali, Istirahat, Pulang, Keterangan
     */
    public function getListAbsensiPeserta(string $idPeserta, array $filters = [], int $perPage = 10)
    {
        $query = Absensi::where('id_peserta', $idPeserta)
            ->with(['sesi', 'jamKantor', 'peserta'])
            ->where('tipe_absensi', 'masuk'); // Hanya ambil record masuk

        // Filter tanggal from
        if (!empty($filters['date_from'])) {
            $query->where('tanggal', '>=', $filters['date_from']);
        }

        // Filter tanggal to
        if (!empty($filters['date_to'])) {
            $query->where('tanggal', '<=', $filters['date_to']);
        }

        // Sort direction
        if (!empty($filters['sort_direction'])) {
            $direction = strtolower($filters['sort_direction']) === 'asc' ? 'asc' : 'desc';
            $query->orderBy('tanggal', $direction);
        } else {
            $query->orderBy('tanggal', 'desc'); // Default terbaru
        }

        return $query->paginate($perPage);
    }

    /**
     * Format list absensi untuk response sesuai design
     */
    public function formatListAbsensi($paginatedData)
    {
        $formatted = $paginatedData->getCollection()->map(function ($absensi) {
            return [
                'id' => $absensi->id,
                'nama_peserta' => $absensi->peserta->nama ?? null,
                'tanggal' => $absensi->tanggal,
                'sesi_nama' => $absensi->sesi->nama ?? null,
                
                // Jam masuk dari real + status
                'masuk' => [
                    'jam' => $absensi->jam_masuk_real,
                    'status' => $absensi->status, // 'hadir' atau 'terlambat'
                ],
                
                // Jam kantor reference
                'jam_kantor' => $absensi->jamKantor ? [
                    'masuk' => $absensi->jamKantor->masuk,
                    'istirahat' => $absensi->jamKantor->istirahat,
                    'kembali' => $absensi->jamKantor->kembali,
                    'pulang' => $absensi->jamKantor->pulang,
                ] : null,
                
                // Jam actual peserta
                'kembali' => $absensi->jamKantor->kembali ?? null, // dari jam kantor
                'istirahat' => $absensi->jamKantor->istirahat ?? null, // dari jam kantor
                'pulang' => $absensi->jam_pulang_real, // jam pulang real jika ada
                
                // Keterangan/badge
                'keterangan' => $this->getKeterangan($absensi),
                
                'created_at' => $absensi->created_at,
                'updated_at' => $absensi->updated_at,
            ];
        });

        return [
            'data' => $formatted,
            'pagination' => [
                'current_page' => $paginatedData->currentPage(),
                'per_page' => $paginatedData->perPage(),
                'total' => $paginatedData->total(),
                'last_page' => $paginatedData->lastPage(),
                'from' => $paginatedData->firstItem(),
                'to' => $paginatedData->lastItem(),
            ]
        ];
    }

    /**
     * Helper: Dapatkan keterangan/badge status
     */
    private function getKeterangan($absensi)
    {
        // Cek apakah ada izin/sakit
        $izin = DB::table('izin')
            ->where('id_peserta', $absensi->id_peserta)
            ->where('mulai', '<=', $absensi->tanggal)
            ->where('selesai', '>=', $absensi->tanggal)
            ->where('status_izin', 'diterima')
            ->first();

        if ($izin) {
            return [
                'type' => strtoupper($izin->jenis), // 'IZIN' atau 'SAKIT'
                'badge_color' => $izin->jenis === 'sakit' ? 'red' : 'orange',
            ];
        }

        // Jika tidak ada izin, gunakan status masuk
        return [
            'type' => $absensi->status === 'hadir' ? 'MASUK' : 'TERLAMBAT',
            'badge_color' => $absensi->status === 'hadir' ? 'blue' : 'red',
        ];
    }
}