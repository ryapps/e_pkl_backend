<?php

namespace App\Http\Handlers;

use App\Helpers\UploadHelper;
use App\Interfaces\PesertaInterface;
use App\Interfaces\UserInterface;
use App\Services\MagangService;
use Illuminate\Http\UploadedFile;
use App\Interfaces\MentorInterface;

class MentorHandler
{
    private MentorInterface $mentorRepo;
    private UserInterface $userRepo;
    private PesertaInterface $pesertaRepo;
    private MagangService $magangService;

    public function __construct(
        MentorInterface $mentorRepo,
        UserInterface $user,
        PesertaInterface $pesertaRepo,
        MagangService $magangService
    ) {
        $this->mentorRepo = $mentorRepo;
        $this->userRepo = $user;
        $this->pesertaRepo = $pesertaRepo;
        $this->magangService = $magangService;
    }

    /**
     * Simpan mentor baru
     */
    public function createMentor(array $data)
    {
        $user = auth()->user();

        // role perusahaan
        if ($user->perusahaan && $user->perusahaan->id) {
            $data['id_perusahaan'] = $user->perusahaan->id;
            unset($data['id_cabang']);
        }

        // role cabang
        if (
            empty($data['id_perusahaan']) &&
            $user->cabang &&
            $user->cabang->perusahaan
        ) {
            $data['id_perusahaan'] = $user->cabang->perusahaan->id;
            $data['id_cabang'] = $user->cabang->id;
        }

        // buat user baru && hash password
        $data['password'] = bcrypt($data['password']);

        // pengecekan dan upload foto avatar
        if (!empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            $userAvatar = UploadHelper::uploadImage(
                $data['avatar'],
                "mentor/avatar"
            );
            $data['avatar'] = $userAvatar;
        }

        // set id_cabang_aktif dari id_cabang (jika ada)
        if (!empty($data['id_cabang'])) {
            $data['id_cabang_aktif'] = $data['id_cabang'];
        }

        // buat user
        $user = $this->userRepo->create($data);
        $user->assignRole('mentor');

        // simpan mentor
        $data['id_user'] = $user->id;
        $mentor = $this->mentorRepo->store($data);

        return $mentor;
    }

    /**
     * Update mentor
     */
    public function updateMentor(string $id, array $data)
    {
        // cek apakah ada mentor dengan id tersebut
        $mentor = $this->mentorRepo->show($id);
        if (!$mentor) {
            throw new \Exception("Mentor tidak ditemukan");
        }

        $id_user = $mentor->user->id;

        // hash password
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        // upload foto menggunakan upload helper
        if (!empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            $userAvatar = UploadHelper::uploadImage(
                $data['avatar'],
                "mentor/avatar"
            );
            $data['avatar'] = $userAvatar;
        }

        // set id_cabang_aktif dari id_cabang (jika berubah)
        if (isset($data['id_cabang'])) {
            $data['id_cabang_aktif'] = $data['id_cabang'];
        }

        // update user & mentor
        $this->userRepo->update($id_user, $data);
        $mentor = $this->mentorRepo->update($id, $data);

        return $mentor;
    }

    /**
     * Hapus mentor
     */
    public function deleteMentor(string $id)
    {
        $mentor = $this->mentorRepo->show($id);
        if (!$mentor) {
            throw new \Exception("Mentor tidak ditemukan");
        }

        $user = $mentor->user;
        // hapus mentor
        $this->mentorRepo->delete($id);
        // // hapus user terkait
        // $this->userRepo->delete($user->id);

        return true;
    }

    public function detailMentor(string $id, $filters, $perPage)
    {
        // mengambil data mentor & siswa dari repository
        $mentor = $this->mentorRepo->show($id);
        $siswa = $this->pesertaRepo->getByMentor($id, $filters, $perPage);

        // mengembalikan data dalam bentuk array untuk nantinya di kelola oleh resource nya
        return [
            'mentor' => $mentor,
            'siswa' => $siswa,
        ];
    }

    public function addSiswaBimbingan(array $data): bool
    {
        $mentor = $this->mentorRepo->show($data['id_mentor']);
            if (!$mentor) {
            return false;
        }

        $payload = [
            'id_mentor' => $mentor->id,
            // 'id_divisi' => $mentor->id_divisi,
            // 'id_cabang' => $mentor->id_cabang,
        ];

        foreach ($data['siswa'] as $idPeserta) {
            $this->pesertaRepo->update($idPeserta, $payload);
        }

        return true;
    }
}
