<?php

namespace App\Providers;

use Carbon\Carbon;
use App\Helpers\Api;
use App\Interfaces\FotoInterface;
use App\Interfaces\IzinInterface;
use App\Interfaces\RfidInterface;
use App\Interfaces\UserInterface;
use App\Interfaces\AdminInterface;
use App\Interfaces\PiketInterface;
use App\Interfaces\RouteInterface;
use App\Interfaces\SuratInterface;
use App\Interfaces\CabangInterface;
use App\Interfaces\DivisiInterface;
use App\Interfaces\JurnalInterface;
use App\Interfaces\MagangInterface;
use App\Interfaces\MentorInterface;
use App\Interfaces\ProyekInterface;
use App\Interfaces\RevisiInterface;
use App\Interfaces\AbsensiInterface;
use App\Interfaces\JurusanInterface;
use App\Interfaces\PesertaInterface;
use App\Interfaces\SekolahInterface;
use App\Repositories\FotoRepository;
use App\Repositories\IzinRepository;
use App\Repositories\RfidRepository;
use App\Repositories\UserRepository;
use App\Interfaces\ApprovalInterface;
use App\Interfaces\KategoriInterface;
use App\Interfaces\LowonganInterface;
use App\Interfaces\PresensiInterface;
use App\Interfaces\ProgressInterface;
use App\Interfaces\ReminderInterface;
use App\Repositories\AdminRepository;
use App\Repositories\PiketRepository;
use App\Repositories\RouteRepository;
use App\Repositories\SuratRepository;
use Illuminate\Support\Facades\Event;
use App\Interfaces\JamKantorInterface;
use App\Interfaces\KehadiranInterface;
use App\Interfaces\PostinganInterface;
use App\Repositories\CabangRepository;
use App\Repositories\DivisiRepository;
use App\Repositories\JurnalRepository;
use App\Repositories\MagangRepository;
use App\Repositories\MentorRepository;
use App\Repositories\ProyekRepository;
use App\Repositories\RevisiRepository;
use App\Interfaces\NotifikasiInterface;
use App\Interfaces\PerusahaanInterface;
use App\Interfaces\PresentasiInterface;
use App\Interfaces\SuperAdminInterface;
use App\Interfaces\SuratAdminInterface;
use App\Repositories\AbsensiRepository;
use App\Repositories\JurusanRepository;
use App\Repositories\PesertaRepository;
use App\Repositories\SekolahRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\AdminCabangInterface;
use App\Interfaces\RekapCabangInterface;
use App\Interfaces\SuratCabangInterface;
use App\Repositories\ApprovalRepository;
use App\Repositories\KategoriRepository;
use App\Repositories\LowonganRepository;
use App\Repositories\PresensiRepository;
use App\Repositories\ProgressRepository;
use App\Repositories\ReminderRepository;
use App\Interfaces\DivisiCabangInterface;
use App\Interfaces\PiketPesertaInterface;
use App\Interfaces\ProfilMentorInterface;
use App\Repositories\JamKantorRepository;
use App\Repositories\KehadiranRepository;
use App\Repositories\PostinganRepository;
use App\Interfaces\PasswordResetInterface;
use App\Repositories\NotifikasiRepository;
use App\Repositories\PerusahaanRepository;
use App\Repositories\PresentasiRepository;
use App\Repositories\SuperAdminRepository;
use App\Repositories\SuratAdminRepository;
use App\Interfaces\DaftarApprovalInterface;
use App\Interfaces\RekapKehadiranInterface;
use App\Interfaces\RfidPerusahaanInterface;
use App\Repositories\AdminCabangRepository;
use App\Repositories\RekapCabangRepository;
use App\Repositories\SuratCabangRepository;
use App\Interfaces\AdminPerusahaanInterface;
use App\Interfaces\SesiInterface;
use App\Repositories\SesiRepository;
use App\Interfaces\SesiPesertaInterface;
use App\Repositories\SesiPesertaRepository;
use App\Interfaces\RekapPerusahaanInterface;
use App\Interfaces\SuratPenerimaanInterface;
use App\Interfaces\SuratPerusahaanInterface;
use App\Repositories\DivisiCabangRepository;
use App\Repositories\PiketPesertaRepository;
use App\Repositories\ProfilMentorRepository;
use App\Interfaces\JadwalPresentasiInterface;
use App\Interfaces\PerusahaanJurnalInterface;
use App\Repositories\PasswordResetRepository;
use App\Repositories\DaftarApprovalRepository;
use App\Repositories\RekapKehadiranRepository;
use App\Repositories\RfidPerusahaanRepository;
use App\Interfaces\DaftarApprovalIzinInterface;
use App\Repositories\AdminPerusahaanRepository;
use App\Repositories\RekapPerusahaanRepository;
use App\Repositories\SuratPenerimaanRepository;
use App\Repositories\SuratPerusahaanRepository;
use App\Repositories\JadwalPresentasiRepository;
use App\Repositories\PerusahaanJurnalRepository;
use App\Repositories\DaftarApprovalIzinRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AbsensiInterface::class, AbsensiRepository::class);
        $this->app->bind(CabangInterface::class, CabangRepository::class);
        $this->app->bind(DivisiInterface::class, DivisiRepository::class);
        $this->app->bind(DivisiInterface::class, DivisiCabangRepository::class);
        $this->app->bind(FotoInterface::class, FotoRepository::class);
        $this->app->bind(IzinInterface::class, IzinRepository::class);
        $this->app->bind(JadwalPresentasiInterface::class, JadwalPresentasiRepository::class);
        $this->app->bind(JamKantorInterface::class, JamKantorRepository::class);
        $this->app->bind(JurusanInterface::class, JurusanRepository::class);
        $this->app->bind(KategoriInterface::class, KategoriRepository::class);
        $this->app->bind(LowonganInterface::class, LowonganRepository::class);
        $this->app->bind(MagangInterface::class, MagangRepository::class);
        $this->app->bind(MentorInterface::class, MentorRepository::class);
        $this->app->bind(NotifikasiInterface::class, NotifikasiRepository::class);
        $this->app->bind(PerusahaanInterface::class, PerusahaanRepository::class);
        $this->app->bind(PesertaInterface::class, PesertaRepository::class);
        $this->app->bind(PiketInterface::class, PiketRepository::class);
        $this->app->bind(PresentasiInterface::class, PresentasiRepository::class);
        $this->app->bind(ProgressInterface::class, ProgressRepository::class);
        $this->app->bind(ProyekInterface::class, ProyekRepository::class);
        $this->app->bind(RevisiInterface::class, RevisiRepository::class);
        $this->app->bind(RfidInterface::class, RfidRepository::class);
        $this->app->bind(SekolahInterface::class, SekolahRepository::class);
        $this->app->bind(SuratInterface::class, SuratRepository::class);
        $this->app->bind(UserInterface::class, UserRepository::class);
        $this->app->bind(PasswordResetInterface::class, PasswordResetRepository::class);
        $this->app->bind(AdminInterface::class, AdminRepository::class);
        $this->app->bind(JurnalInterface::class, JurnalRepository::class);
        $this->app->bind(KehadiranInterface::class, KehadiranRepository::class);
        $this->app->bind(RekapKehadiranInterface::class, RekapKehadiranRepository::class);
        $this->app->bind(RouteInterface::class, RouteRepository::class);
        $this->app->bind(RekapCabangInterface::class, RekapCabangRepository::class);
        $this->app->bind(RekapPerusahaanInterface::class, RekapPerusahaanRepository::class);
        $this->app->bind(PostinganInterface::class, PostinganRepository::class);
        $this->app->bind(ReminderInterface::class, ReminderRepository::class);
        $this->app->bind(SuratCabangInterface::class, SuratCabangRepository::class);
        $this->app->bind(ApprovalInterface::class, ApprovalRepository::class);
        $this->app->bind(SuperAdminInterface::class, SuperAdminRepository::class);
        $this->app->bind(DivisiInterface::class, DivisiRepository::class);
        $this->app->bind(CabangInterface::class, CabangRepository::class);
        $this->app->bind(AdminPerusahaanInterface::class, AdminPerusahaanRepository::class);
        $this->app->bind(SuratCabangInterface::class, SuratCabangRepository::class);
        $this->app->bind(RfidPerusahaanInterface::class, RfidPerusahaanRepository::class);
        $this->app->bind(PresensiInterface::class, PresensiRepository::class);
        $this->app->bind(AdminCabangInterface::class, AdminCabangRepository::class);
        $this->app->bind(ProfilMentorInterface::class, ProfilMentorRepository::class);
        $this->app->bind(RfidInterface::class, RfidRepository::class);
        $this->app->bind(AdminCabangInterface::class, AdminCabangRepository::class);
        $this->app->bind(SuratPerusahaanInterface::class, SuratPerusahaanRepository::class);
        $this->app->bind(SuratAdminInterface::class, SuratAdminRepository::class);
        $this->app->bind(SuratPenerimaanInterface::class, SuratPenerimaanRepository::class);
        $this->app->bind(SesiInterface::class, SesiRepository::class);
        $this->app->bind(SesiPesertaInterface::class, SesiPesertaRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.UTF-8');
        Event::listen(function (\SocialiteProviders\Manager\SocialiteWasCalled $event) {
            $event->extendSocialite('google', \SocialiteProviders\Google\Provider::class);
        });
        // Model::preventLazyLoading();
    }
}
