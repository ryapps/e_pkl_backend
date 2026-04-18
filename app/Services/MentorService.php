<?php

namespace App\Services;

use Exception;
use App\Helpers\Api;
use Illuminate\Support\Str;
use App\Services\FotoService;
use App\Interfaces\UserInterface;
use Illuminate\Support\Facades\DB;
use App\Interfaces\MentorInterface;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\MentorResource;
use App\Http\Resources\MentorDetailResource;
use Symfony\Component\HttpFoundation\Response;

class MentorService
{
    private UserInterface $userInterface;
    private MentorInterface $mentorInterface;
    private FotoService $foto;

    public function __construct(MentorInterface $mentorInterface, FotoService $foto, UserInterface $userInterface)
    {
        $this->mentorInterface = $mentorInterface;
        $this->foto = $foto;
        $this->userInterface = $userInterface;
    }

    public function getAllMentor()
    {
        $id_cabang = auth('sanctum')->user()->id_cabang_aktif;
        $cacheKey = 'mentor_cabang_' . $id_cabang;

        return Cache::remember($cacheKey, 3600, function () use ($id_cabang) {
            return $this->mentorInterface->getAll($id_cabang);
        });
    }

  public function findMentor(string $id)
    {
        $cacheKey = 'mentor_'.$id;

        return Cache::remember($cacheKey, 3600, function () use ($id) {
            return $this->mentorInterface->find($id);
        });
    }

    public function simpanMentor($id = null, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $id_cabang = auth('sanctum')->user()->id_cabang_aktif;

            if (!$id_cabang) {
                return null; // tidak ada cabang aktif
            }

            if ($id) {
                $mentor = $this->mentorInterface->find($id);

                if (!$mentor) {
                    return 'not_found';
                }

                $id_user = $mentor->user->id;
                $this->userInterface->update($id_user, $data);
                $mentor = $this->mentorInterface->update($id, $data);

                Cache::forget('mentor_' . $id);
                Cache::forget('mentor_cabang' . $id_cabang);
            } else {
                $user = $this->userInterface->create([
                    'nama'     => $data['nama'],
                    'email'    => $data['email'],
                    'id_cabang_aktif' => $id_cabang,
                    'telepon'  => $data['telepon'],
                    'password' => bcrypt($data['password']),
                ]);

                $user->assignRole('Mentor');

                $mentor = $this->mentorInterface->create([
                    'id'        => Str::uuid(),
                    'id_divisi' => $data['id_divisi'],
                    'id_user'   => $user->id,
                    'id_cabang' => $id_cabang
                ]);

                Cache::forget('mentor_cabang' . $id_cabang);
            }

            // Upload foto jika ada
            foreach (['profile', 'cover'] as $tipe) {
                if (!empty($data[$tipe])) {
                    $this->foto->updateFoto($data[$tipe], $mentor->id, $tipe, 'mentor');
                }
            }

            return $mentor;
        });
    }


    public function deleteMentor(string $id): bool
    {
        $mentor = $this->mentorInterface->find($id);

        if (!$mentor) {
            return false; // mentor tidak ditemukan
        }

        $this->mentorInterface->delete($id);
        $this->userInterface->delete($mentor->id_user);

        Cache::forget('mentor_cabang' . $mentor->id_cabang);

        return true; // berhasil hapus
    }
}
