<?php

use App\Helpers\Enum\RoleEnum;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminCabangController;
use App\Http\Controllers\AdminPerusahaanController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\UpdatePasswordController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\DashboardCabangController;
use App\Http\Controllers\DashboardSuperAdminController;
use App\Http\Controllers\DivisiCabangController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\ExportSuratController;
use App\Http\Controllers\JadwalPresentasiController;
use App\Http\Controllers\JamKantorController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PiketController;
use App\Http\Controllers\PostinganController;
use App\Http\Controllers\PresentasiController;
use App\Http\Controllers\ProfilMentorController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\RevisiController;
use App\Http\Controllers\RfidController;
use App\Http\Controllers\RfidPerusahaanController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\SesiPesertaController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SuratAdminController;
use App\Http\Controllers\SuratCabangController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\SuratPenerimaanController;
use App\Http\Controllers\SuratPerusahaanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'login']);
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/assign/{role}', [RegisterController::class, 'assignRole']);
Route::get('auth/google/redirect', [GoogleAuthController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);
Route::post('/send-otp', [PasswordResetController::class, 'sendOtp']);
Route::post('/verify-otp', [PasswordResetController::class, 'verifyOtp']);
Route::post('/new-password', [PasswordResetController::class, 'newPassword']);
Route::get('/lowongan-all', [LowonganController::class, 'getAllLowongan']);
Route::get('/lowongan/{id}/detail', [LowonganController::class, 'show']);
//show mitra di dashboard
Route::get('/mitra-all', [PerusahaanController::class, 'getMitra']);
Route::get('/mitra/{id}/detail', [PerusahaanController::class, 'showMitra']);

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('set-password', [GoogleAuthController::class, 'setPassword']);
    Route::post('update-password', [UpdatePasswordController::class, 'updatePassword']);
    Route::post('logout', [LoginController::class, 'logout']);
    Route::get('get-user', [LoginController::class, 'getData']);

    // role superadmin
    Route::middleware(['role:' . RoleEnum::SUPERADMIN->value])->group(function () {

        // Route::get('superadmin/perusahaan-all', [PerusahaanController::class, 'index']);
        Route::apiResource('superadmin-postingan', PostinganController::class);

        // manage perusahaan
        // Route::apiResource('superadmin-manage-perusahaan', PerusahaanController::class)->except(['destroy']);
        Route::prefix('superadmin-manage-perusahaan')->group(function () {
            Route::get('daftar-cabang', [CabangController::class, 'getAllCabangSuperadmin']);
            Route::get('daftar-perusahaan', [PerusahaanController::class, 'getAllPerusahan']);
        });

        // dashboard
        Route::prefix('dashboard-superadmin')->group(function () {
            Route::get('all-participants', [SuperAdminController::class, 'allParticipants']);
            // Route::get('total-peserta-per-cabang', [DashboardSuperAdminController::class, 'totalPesertaPerCabang']);
            Route::get('tren-perusahaan', [SuperAdminController::class, 'trenPerusahaan']);
            Route::get('perusahaan-cabang-terbanyak', [SuperAdminController::class, 'perusahaanCabangTerbanyak']);
            Route::get('perusahaan-peserta-magang-terbanyak', [SuperAdminController::class, 'perusahaanPesertaMagangTerbanyak']);
            Route::get('perusahaan-terbaru-gabung', [SuperAdminController::class, 'perusahaanTerbaruGabung']);
            Route::get('admin-online', [SuperAdminController::class, 'adminOnline']);
            // Route::get('perusahaan-total-peserta', [DashboardSuperAdminController::class, 'perusahaanTotalPeserta']);
            // Route::get('status-online-offline', [DashboardSuperAdminController::class, 'statusOnlineOffline']);
            // Route::get('daftar-perusahaan/{id}/detail', [PerusahaanController::class, 'dashboardStatistik']);
        });
        // Detail Perusahaan dashboard
        Route::prefix('detail-perusahaan-dashboard')->group(function () {
            Route::get('header/{idPerusahaan}', [SuperAdminController::class, 'getDetailPerusahaanHeader']);
            Route::get('{idPerusahaan}/statistik-kehadiran', [SuperAdminController::class, 'statistikKehadiran']);
            Route::get('{idPerusahaan}/statistik-peserta-magang', [SuperAdminController::class, 'statistikPesertaMagang']);
        });

        // profile superadmin
        Route::prefix('profile')->group(function () {
            Route::get('superadmin', [SuperAdminController::class, 'getProfile']);
            Route::get('download-dokumen/{type}', [SuperAdminController::class, 'downloadDokumen']);
            Route::put('superadmin/edit', [SuperAdminController::class, 'updateProfile']);
            Route::put('superadmin/avatar   ', [SuperAdminController::class, 'updateAvatar']);
        });
    });

    // role perusahaan
    Route::middleware(['role:' . RoleEnum::PERUSAHAAN->value])->group(function () {
        // Lengkapi Data Diri
        Route::prefix('perusahaan/profile')->group(function () {
            Route::post('lengkapi-data', [PerusahaanController::class, 'store']);
            Route::put('update', [PerusahaanController::class, 'update']);
            Route::get('/', [PerusahaanController::class, 'index']);
        });

        Route::get('complete/perusahaan', [PerusahaanController::class, 'isCompleteProfil']);

        // Rekap Perusahaan
        Route::prefix('perusahaan/rekap')->group(function () {
            Route::get('perusahaan', [PerusahaanController::class, 'getRekap']);
            Route::get('absensi/{cabangID?}', [PerusahaanController::class, 'getRekapAbsensi']);
            Route::get('peserta/{cabangID?}', [PerusahaanController::class, 'getRekapPeserta']);
            Route::get('jurnal/{cabangID?}', [PerusahaanController::class, 'getRekapJurnal']);
            Route::get('pendaftar/{cabangID?}', [PerusahaanController::class, 'getRekapPendaftar']);
        });
    
        // Kategori
        Route::prefix('perusahaan')
            ->name('perusahaan.')
            ->group(function () {
            Route::apiResource('manage-kategori', KategoriController::class);
        });

        // Divisi
        Route::prefix('perusahaan')
            ->name('perusahaan.')
            ->group(function () {
            Route::apiResource('divisi', DivisiController::class)->except(['index']);
            Route::get('divisi', [DivisiController::class, 'getDivisiPerusahaan']);
        });

        // Mentor
        Route::prefix('perusahaan')
            ->name('perusahaan.')
            ->group(function () {
            Route::apiResource('manage-mentor', MentorController::class);
            // Mentor tambah siswa
            Route::post('manage-mentor/tambah-siswa', [MentorController::class, 'tambahSiswa']);
            // Mentor pindah divisi siswa
            Route::put('manage-mentor/pindah-divisi-siswa/{id}', [PesertaController::class, 'updateDivisiMentor']);
        });

        Route::prefix('perusahaan')
            ->name('perusahaan.')
            ->group(function () {
            Route::apiResource('manage-lowongan', LowonganController::class)->except('destroy');
        });

        // Menu Approval
        Route::prefix('perusahaan/approval')->name('perusahaan.')->group(function () {
            Route::put('approve-izin/{id}', [AttendanceController::class, 'update']);
            Route::put('approve-magang/{id}', [MagangController::class, 'update']);
            Route::get('daftar', [ApprovalController::class, 'getDaftarApproval']);
            Route::get('izin', [ApprovalController::class, 'getDaftarApprovalIzin']);
            Route::get('daftar-detail/{id}', [ApprovalController::class, 'getDetailDaftar']);
        });

        // Kelola cabang
        Route::prefix('perusahaan/manage-cabang')->controller(CabangController::class)->group(function () {
            Route::get('/', 'index');
            Route::get('/{id}', 'getDetailCabang');
            Route::post('/', 'store');
            Route::put('/{id}', 'updateCabang');
            Route::delete('/{id}', 'destroy');
        });

        // Profile-admin-perusahaan
        route::get('profile-admin', [PerusahaanController::class, 'getProfileAdmin']);
        route::put('profile-admin', [PerusahaanController::class, 'updateProfileAdmin']);

       Route::apiResource('perusahaan/sesi', SesiController::class);

       Route::prefix('perusahaan')->group(function(){
            Route::get('{sesiId}/peserta-sesi', [SesiPesertaController::class, 'getPesertaSesi']);
            Route::post('{id}/tambah-peserta', [SesiPesertaController::class, 'assignPeserta']);
            Route::put('{pesertaId}/pindah-sesi', [SesiPesertaController::class, 'pindahSesi']);
            Route::delete('/peserta/{pesertaId}/sesi/{sesiId}', [SesiPesertaController::class, 'hapusPesertaSesi']);
       });

        Route::get('perusahaan/jam-kantor', [JamKantorController::class, 'index']);
        Route::put('perusahaan/jam-kantor/bulk', [JamKantorController::class, 'bulkSave']);

        // Menampilkan detail peserta berdasarkan perusahaan
        Route::get('/peserta/detail/{id}', [PesertaController::class, 'getDetailPesertaByPerusahaan']);
        // Menampilkan daftar peserta berdasarkan perusahaan dengan filter & pagination
        Route::get('/peserta/perusahaan', [PesertaController::class, 'getPesertaByPerusahaanUser']);
        // Menampilkan detail junal peserta berdasarrkan perusahaan
        Route::get('peserta/detail-jurnal/{id_jurnal}', [PesertaController::class, 'getDetailJurnalPeserta']);

        // Dashboard perusahaan
        Route::get('dashboard-perusahaan/{id}', [CabangController::class, 'getDashboard']);
        //  Route::get('dashboard-perusahaan/{id}', [PerusahaanController::class, 'dashboardStatistik']);

        // Profil setting
        Route::prefix('profil-setting-perusahaan')->group(function () {
            Route::get('/cabang', [CabangController::class, 'findProfilSettingCabang']);
            Route::delete('/delete-cabang/{id}', [CabangController::class, 'deleteCabang']);
            Route::post('/update-password', [UpdatePasswordController::class, 'updatePassword']);
        });

        // Route::prefix('profil-cabang-perusahaan')->group(function () {
        //     Route::get('all', [CabangController::class, 'getAlldata']);
        //     Route::get('detail', [CabangController::class, 'getCabang']);
        // });

        // lowongan
        Route::put('perusahaan-lowongan/{id}/tutup', [LowonganController::class, 'tutupLowongan']);

        // Absensi - Perusahaan
        Route::prefix('perusahaan-absensi')->group(function () {
            // Rekap: Summary data kehadiran (total hari ini, total keseluruhan)
            // Sama dengan /cabang-absensi/rekap-absensi - gunakan /perusahaan-absensi/data
            Route::get('data', [AbsensiController::class, 'getAbsensi']);
            
            // List: Detail kehadiran peserta dengan filtering & pagination
            Route::get('list-absensi', [AbsensiController::class, 'getListAbsensiAll']);
            
            // Update tanggal kehadiran
            Route::patch('update-tanggal/{id}', [AbsensiController::class, 'updateTanggal']);
        });

        // export data absensi
        Route::prefix('perusahaan-export')->group(function () {
            Route::get('pdf', [KehadiranController::class, 'exportPDF']);
            Route::get('excel', [KehadiranController::class, 'exportExcel']);
        });

        // total
        Route::prefix('perusahaan-total')->group(function () {
            Route::get('absensi', [AbsensiController::class, 'getTotalAbsensi']);
            Route::get('cabang-jurnal', [PerusahaanController::class, 'getTotalCabang']);
            Route::get('peserta', [CabangController::class, 'getTotalPeserta']);
            Route::get('isi-jurnal', [JurnalController::class, 'TotalIsiJurnalPerMinggu']);
            Route::get('statistik-peserta', [PesertaController::class, 'StatistikPeserta']);
        });
        Route::get('perusahaan/download/image/{folder}/{file}/{year}/{month}/{filename}', [PerusahaanController::class, 'downloadImage']);

        // perusahaan rfid
        Route::apiResource('perusahaan-rfid', RfidController::class);
        // jurnal perusahaan
        Route::apiResource('perusahaan-jurnal', JurnalController::class);
        Route::prefix('jurnal-perusahaan')->group(function () {
            Route::get('/pdf', [JurnalController::class, 'exportPDF']);
            Route::get('/excel', [JurnalController::class, 'exportExcel']);
        });
        // Piket
        Route::post('perusahaan-piket/{id}/peserta', [PiketController::class, 'addPeserta']);
        Route::delete('perusahaan-piket/{id}/peserta', [PiketController::class, 'removePeserta']);
        Route::apiResource('perusahaan-piket', PiketController::class);
        // divisi cabang
        // Route::get('perusahaan-divisi/{cabangId}', [DivisiController::class, 'getByCabang']);
        // Route::apiResource('perusahaan-divisi-cabang', DivisiCabangController::class);
        // manajemen mitra
        Route::apiResource('perusahaan-manage-mitra', SekolahController::class);
        // manajemen admin
        Route::apiResource('perusahaan-manage-admin', AdminPerusahaanController::class);
        // manajemen cabang
        Route::post('set-cabang-aktif/{id}', [CabangController::class, 'setCabangAktif']);

        // surat peringatan
        Route::prefix('surat-peringatan')->group(function () {
            Route::apiResource('perusahaan', SuratPerusahaanController::class);
            // Route::post('perusahaan/{id}/delete', [SuratPerusahaanController::class, 'destroy']);

            // export & download detail (mirror existing routes)
            Route::get('perusahaan/all-peringatan/export', [SuratPerusahaanController::class, 'exportAllDataSP'])
                ->name('surat-peringatan-perusahaan.export');
            Route::get('perusahaan/{id}/download-pdf', [SuratPerusahaanController::class, 'downloadDetailSPtoPdf'])
                ->whereUuid('id')
                ->name('surat-peringatan-perusahaan.download-pdf');
        });

        //surat penerimaan
        Route::apiResource('perusahaan-surat-penerimaan', SuratPenerimaanController::class); // bisa list(semua data) dan detail menggunakan idnya 
        Route::prefix('perusahaan-surat')->group(function () {
            Route::get('list-excel', [SuratPenerimaanController::class, 'exportExcel']);
            Route::get('penerimaan-me', [SuratPenerimaanController::class, 'mySurat']);
            Route::get('list-pdf', [SuratPenerimaanController::class, 'exportPDF']);
            Route::get('detail/{id_surat}', [SuratPenerimaanController::class, 'detailPDF']);
            //Route::get('surat-penerimaan/{id_cabang}', [SuratController::class, 'index']); // Menampilkan seluruh surat penerimaan berdasarkan cabang
            //Route::get('surat-penerimaan/detail/{id_peserta}', [SuratController::class, 'ShowDetailSuratPenerimaan']); //  Menampilkan detail surat peneriman berdasarkan id peserta magang

            // Perusahaan Profile
            Route::get('perusahaan/status-profil', [PerusahaanController::class, 'hasProfilPerusahaan']);
        });
    });
    // =================================================================================================================
    // =================================================================================================================
    // role cabang
    Route::middleware(['role:' . RoleEnum::CABANG->value])->group(function () {
        // Lengkapi Data Diri
        Route::prefix('cabang/profile')->group(function () {
            Route::post('lengkapi-data', [CabangController::class, 'store']);
            Route::put('update', [CabangController::class, 'updateProfile']);
            Route::get('/', [CabangController::class, 'Profile']);
        });

        Route::get('complete/cabang', [CabangController::class, 'isCompleteProfil']);
        // Kategori
            Route::apiResource('cabang/manage-kategori', KategoriController::class);

        // Divisi
        Route::prefix('cabang/divisi')->group(function () {
            Route::get('/', [DivisiController::class, 'getDivisiCabang']);
            Route::get('{id}', [DivisiController::class, 'show']);
            Route::post('/', [DivisiController::class, 'store']);
            Route::put('{id}', [DivisiController::class, 'update']);
            Route::delete('{id}', [DivisiController::class, 'destroy']);
        });
        
        // Lowongan
        Route::apiResource('cabang/manage-lowongan', LowonganController::class)->except('destroy');

         // Menu Approval
        Route::prefix( 'cabang/approval')->group(function () {
            Route::put('approve-izin/{id}', [AttendanceController::class, 'update']);
            Route::put('approve-magang/{id}', [MagangController::class, 'update']);
            Route::get('daftar', [ApprovalController::class, 'getDaftarApproval']);
            Route::get('izin', [ApprovalController::class, 'getDaftarApprovalIzin']);
            Route::get('daftar-detail/{id}', [ApprovalController::class, 'getDetailDaftar']);
        });

        Route::apiResource('cabang/sesi', SesiController::class);

        Route::prefix('cabang')->group(function(){
            Route::get('{sesiId}/peserta-sesi', [SesiPesertaController::class, 'getPesertaSesi']);
            Route::post('{id}/tambah-peserta', [SesiPesertaController::class, 'assignPeserta']);
            Route::put('{pesertaId}/pindah-sesi', [SesiPesertaController::class, 'pindahSesi']);
            Route::delete('/peserta/{pesertaId}/sesi/{sesiId}', [SesiPesertaController::class, 'hapusPesertaSesi']);
        });

        Route::get('cabang/jam-kantor', [JamKantorController::class, 'index']);
        Route::put('cabang/jam-kantor/bulk', [JamKantorController::class, 'bulkSave']);

        // Mentor Cabang API
        Route::prefix('cabang/manage-mentor')->group(function () {
            // Route::apiResource('/', MentorController::class);
            Route::get('/', [MentorController::class, 'index']);
            Route::post('/', [MentorController::class, 'store']);
            Route::put('/{id}', [MentorController::class, 'update']);
            Route::delete('/{id}', [MentorController::class, 'destroy']);
            Route::get('/{id}', [MentorController::class, 'show']);
            Route::post('tambah-siswa', [MentorController::class, 'tambahSiswa']);
            // Route::put('pindah-divisi-siswa/{id}', [MentorController::class, 'pindahDivisi']);
            Route::put('pindah-divisi-siswa/{id}', [PesertaController::class, 'updateDivisiMentor']);
        });

        //Cabang Admin Routes
        Route::prefix('admin-cabang')->group(function () {
            Route::get('/', [AdminCabangController::class, 'index']);
            Route::post('create-admin', [AdminCabangController::class, 'create']);
            Route::get('detail-admin/{id}', [AdminCabangController::class, 'show']);
            Route::put('update-admin/{id}', [AdminCabangController::class, 'update']);
            Route::delete('delete-admin/{id}', [AdminCabangController::class, 'destroy']);
            // Route::get('admin-cabang/search', [AdminCabangController::class, 'search']);
        });

        // dashboard cabang
        Route::get('dashboard-cabang', [DashboardCabangController::class, 'index']);
        Route::get('test', [SuratController::class, 'index']);

        // Profile Cabang
        Route::get('profil-cabang', [CabangController::class, 'getAlldata']);

        // Alternative endpoint (deprecated - use /jam-kantor above instead)
        Route::get('cabang-jam-kantor', [JamKantorController::class, 'getAllByIdCabang']);
        Route::apiResource('cabang-jam-kantor', JamKantorController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('admin-jam-kantor', JamKantorController::class);

        // Absensi - Cabang
        Route::prefix('cabang-absensi')->group(function () {
            // Rekap: Summary data kehadiran (total hari ini, total keseluruhan)
            // Sama dengan /perusahaan-absensi/data - gunakan /cabang-absensi/rekap-absensi
            Route::get('rekap-absensi', [AbsensiController::class, 'getAbsensi']);
            
            // List: Detail kehadiran peserta dengan filtering & pagination
            Route::get('list-absensi', [AbsensiController::class, 'getListAbsensiAll']);
            
            // Update tanggal kehadiran
            Route::patch('update-tanggal/{id}', [AbsensiController::class, 'updateTanggal']);
        });

        // export
        Route::prefix('cabang-export')->group(function () {
            Route::get('excel', [KehadiranController::class, 'exportExcel']);
            Route::get('pdf', [KehadiranController::class, 'exportPDF']);
        });

        // Peserta Magang Cabang
        Route::prefix('cabang-peserta-magang')->group(function () {
            Route::get('/', [PesertaController::class, 'getAllPesertaByCabang']);
            Route::get('/{id}', [PesertaController::class, 'getDetailPesertaByCabang'])
                ->whereUuid('id');
            Route::get('detail-jurnal/{id_jurnal}', [PesertaController::class, 'getDetailJurnalPesertaCabang']);
        });

        // jurnal cabang
        Route::apiResource('jurnal-cabang', JurnalController::class);
        Route::prefix('cabang-jurnal')->group(function () {
            Route::get('/pdf', [JurnalController::class, 'exportPDF']);
            Route::get('/excel', [JurnalController::class, 'exportExcel']);
        });
        // Piket
        Route::prefix('piket-cabang')->group(function () {
            Route::post('{id}/peserta', [PiketController::class, 'addPeserta']);
            Route::delete('{id}/peserta', [PiketController::class, 'removePeserta']);
        });
        Route::apiResource('piket-cabang', PiketController::class);

        // Halaman jam kantor
        // Deprecated: cabang-related jam kantor endpoints are now available under the role-prefixed namespace
        // Use `/api/cabang/jam-kantor/*` for Cabang operations and `/api/perusahaan/jam-kantor/*` for Perusahaan operations


        // rfid
        Route::apiResource('cabang-rfid', RfidController::class);

        //surat penerimaan cabang
        Route::apiResource('cabang-surat-penerimaan', SuratPenerimaanController::class); 
        Route::prefix('cabang-surat')->group(function () {
             Route::get('penerimaan-me', [SuratPenerimaanController::class, 'mySurat']);
            Route::get('list-excel', [SuratPenerimaanController::class, 'exportExcel']);
            Route::get('list-pdf', [SuratPenerimaanController::class, 'exportPDF']);
            Route::get('detail/{id_surat}', [SuratPenerimaanController::class, 'detailPDF']);
            //Route::get('surat-penerimaan/{id_cabang}', [SuratController::class, 'index']); // Menampilkan seluruh surat penerimaan berdasarkan cabang
            //Route::get('surat-penerimaan/detail/{id_peserta}', [SuratController::class, 'ShowDetailSuratPenerimaan']); //  Menampilkan detail surat peneriman berdasarkan id peserta magang

        });

        // Surat peringatan cabang fix
        Route::prefix('surat-peringatan')->group(function () {
            // CRUD under /surat-peringatan/cabang
            Route::apiResource('cabang', SuratCabangController::class);
            Route::post('cabang/{id}/delete', [SuratCabangController::class, 'destroy']);
            // export & download detail (mirror existing routes)
            Route::get('cabang/all-peringatan/export', [SuratCabangController::class, 'exportAllDataSP'])
                ->name('surat-peringatan-cabang.export');
            Route::get('cabang/{id}/download-pdf', [SuratCabangController::class, 'downloadDetailSPtoPdf'])
                ->whereUuid('id')
                ->name('surat-peringatan-cabang.download-pdf');
        });

        // Profile Setting Cabang
        Route::prefix('profile')->group(function () {
            Route::get('setting-cabang', [CabangController::class, 'Profile']);
            Route::get('admin-cabang', [CabangController::class, 'profileAdminCabang']);
            Route::put('admin-cabang', [CabangController::class, 'updateProfileAdminCabang']);
        });
    });

    // Route::middleware(['role:' . RoleEnum::ADMIN->value])->group(function () {
    //     // add update peserta
    //     Route::apiResource('admin-peserta', PesertaController::class)->only(['store', 'update']);
    //     //pendataan
    //     Route::prefix('admin-data-peserta')->group(function () {
    //         Route::get('/peserta-by-cabang', [PesertaController::class, 'showByCabang']);
    //         Route::get('/jurnal-peserta-cabang', [PesertaController::class, 'getJurnalPeserta']);
    //         Route::get('/jurnal-peserta-periode', [PesertaController::class, 'totalJurnalPeriode']);
    //         Route::get('/kehadiran-cabang', [PesertaController::class, 'getKehadiranPesertabyCabang']);
    //     });

    //     // kategori
    //     Route::apiResource('admin-manage-kategori', KategoriController::class);

    //     Route::apiResource('admin-jam-kantor', JamKantorController::class);

    //     //surat
    //     //surat penerimaan
    //     Route::prefix('admin-surat')->group(function () {
    //         Route::get('all-surat', [SuratController::class, 'index']);
    //         Route::get('detail-surat/{id}', [SuratController::class, 'show']);
    //         Route::get('peringatan', [SuratController::class, 'getSuratPeringatan']);
    //         Route::get('penerimaan/{id}', [SuratController::class, 'getSuratPenerimaan']);
    //         Route::get('penerimaan/{id}/export-Excel', [SuratController::class, 'exportExcel']);
    //         Route::get('penerimaan/{id}/export-pdf', [SuratController::class, 'exportPdf']);
    //     });

    //     // Route::apiResource('admin-surat', SuratAdminController::class);
    //     // Route::apiResource('admin-surat', SuratController::class);


    //     //manajemen mentor
    //     Route::prefix('admin-manage-mentor')->group(function () {
    //         Route::put('set-mentor/{mentorId}', [MagangController::class, 'setMentor']);
    //         Route::put('divisi/peserta/{pesertaId}', [MagangController::class, 'editDivisi']);
    //     });
    //     // manage magang
    //     Route::apiResource('admin-manage-magang', MagangController::class)->only(['index', 'show', 'update']);
    //     // manage divisi
    //     Route::apiResource('admin-manage-divisi', DivisiController::class);

    //     // manage mentor
    //     Route::apiResource('admin-mentor', MentorController::class);
    // });

    // role mentor
    Route::middleware(['role:' . RoleEnum::MENTOR->value])->group(function () {

        // manage peserta
        Route::prefix('mentor-manage-peserta')->group(function () {
            Route::get('daftar-peserta', [PesertaController::class, 'daftarPeserta']);
            Route::get('revisi/{pesertaId}', [RevisiController::class, 'getRevisiPeserta']);
            Route::get('peserta-profile/{pesertaId}', [PesertaController::class, 'getProfileByPesertaId']);
            Route::put('revisi-checklist/{pesertaId}', [RevisiController::class, 'updateChecklist']);
            Route::put('update-divisi-mentor/{id}', [PesertaController::class, 'updateDivisiMentor']);
            // Tambah siswa dan pindah divisi untuk mentor (di mentor mereka sendiri)
            Route::post('tambah-siswa', [MentorController::class, 'tambahSiswa']);
            Route::put('{id}/pindah-divisi', [MentorController::class, 'pindahDivisi']);
        });

        // profil mentor
        Route::get('profil-mentor', [ProfilMentorController::class, 'index']);
        Route::put('profil-mentor', [ProfilMentorController::class, 'update']);

        // CRUD Presentasi
        Route::prefix('mentor-manage-presentasi')->group(function () {
            Route::post('/create_presentasi', [JadwalPresentasiController::class, 'store']); //create presentasi dan jadwal presentasi
            Route::get('/', [JadwalPresentasiController::class, 'index']);
            Route::get('detail/{id}', [JadwalPresentasiController::class, 'show']);
            Route::put('update/{id}', [JadwalPresentasiController::class, 'update']);
            Route::post('status/kehadiran', [PresentasiController::class, 'setStatus']);
            Route::delete('delete/{id}', [JadwalPresentasiController::class, 'destroy']); //delete presentasi dan jadwal presentasi
        });
    });

    // role peserta
    Route::middleware(['role:' . RoleEnum::PESERTA->value])->group(function () {
        // Profile
        Route::post('lengkapi-data-peserta', [PesertaController::class, 'store']);
        Route::put('update-data-peserta', [PesertaController::class, 'update']);

        // magang
        Route::post('apply-magang', [MagangController::class, 'store']);
        Route::get('peserta-history-magang', [MagangController::class, 'listHistoryMagang']);

        // peserta
        Route::prefix('peserta')->group(function () {
            Route::get('detail', [PesertaController::class, 'show']);
            Route::get('rekap', [PesertaController::class, 'getRekapPeserta']);
            Route::get('route', [PesertaController::class, 'getDivisiRoute']);
            Route::get('route-detail/{id}', [PesertaController::class, 'getDetailRoute']);
            Route::get('piket', [PiketController::class, 'index']);
            Route::put('foto/{id}', [PesertaController::class, 'updateFoto']);
            Route::delete('progress/{ProgressId}', [ProgressController::class, 'destroy']);
        });

        // izin
        Route::post('peserta-izin', [AttendanceController::class, 'store']);
        Route::get('peserta-izin/{id}', [AttendanceController::class, 'show']);
        Route::put('peserta-izin/{id}', [AttendanceController::class, 'update']);

        // Route::get('/peserta/{id}/detail', [PesertaController::class, 'getPesertaDetailById']); ini fungsinya ga ada hapus aja kalo ga kepake
        // complete
        Route::prefix('complete')->group(function () {
            Route::get('peserta', [PesertaController::class, 'isCompleteProfil']);
            Route::get('magang', [PesertaController::class, 'isMagang']);
            Route::get('lowongan', [PesertaController::class, 'isApplyLowongan']);
        });
        // notifikasi
        Route::prefix('notifikasi')->group(function () {
            Route::get('all', [NotifikasiController::class, 'index']);
            Route::get('jurnal', [NotifikasiController::class, 'jurnal']);
            Route::get('presentasi', [NotifikasiController::class, 'presentasi']);
            Route::get('piket', [NotifikasiController::class, 'piket']);
            Route::patch('read-all', [NotifikasiController::class, 'markAllAsRead']);
            Route::patch('{id}/read', [NotifikasiController::class, 'markAsRead']);
        });
        // presentasi
        Route::get('presentasi', [PresentasiController::class, 'getJadwalForPeserta']);
        Route::post('apply-presentasi', [PresentasiController::class, 'store']);
        Route::apiResource('riwayat-presentasi', PresentasiController::class)->only(['index']);
        // kehadiran
        Route::prefix('kehadiran')->group(function () {
            Route::get('rekap/kehadiran', [KehadiranController::class, 'getRekapKehadiran']);
            Route::get('kehadiran/cetak', [KehadiranController::class, 'cetakAbsensi']);
            Route::post('absen', [KehadiranController::class, 'store']);
            Route::get('history-absen', [KehadiranController::class, 'index']);
        });

        // absensi terintegrasi jam kantor
        Route::prefix('absensi')->group(function () {
            Route::post('record', [AbsensiController::class, 'recordAbsensi']);
            Route::get('status/{id_peserta}/{tanggal}', [AbsensiController::class, 'getStatusAbsensi']);
            Route::get('list', [AbsensiController::class, 'getListAbsensi']);
        });

        // export kehadiran peserta
        Route::prefix('peserta-export')->group(function () {
            Route::get('excel', [KehadiranController::class, 'exportExcel']);
            Route::get('pdf', [KehadiranController::class, 'exportPDF']);
        });

        // revisi
        Route::prefix('peserta-revisi')->group(function () {
            Route::get('/', [RevisiController::class, 'getRevisiPeserta']);
            Route::post('/', [RevisiController::class, 'createRevisi']);
            Route::put('{id}', [RevisiController::class, 'updateRevisi']);
        });
        // jurusan
        Route::apiResource('peserta-jurusan', JurusanController::class);
        // jurnal
        Route::apiResource('peserta-jurnal', JurnalController::class)->only(['store', 'update', 'show']);
        Route::get('history-peserta-jurnal', [JurnalController::class, 'historyJurnalPeserta']);
        // rfid
        Route::apiResource('peserta-rfid', RfidController::class)->only(['index', 'store', 'update']);
    });
});
