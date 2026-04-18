<?php

namespace App\Http\Handlers;

use App\Interfaces\ProfilMentorInterface;
use Illuminate\Support\Facades\Storage;
use App\Models\Mentor;
use Illuminate\Support\Facades\Auth;
use App\Helpers\UploadHelper;
use Illuminate\Http\UploadedFile;

class ProfilMentorHandler
{
    protected ProfilMentorInterface $profilMentorRepository;
    public function __construct(ProfilMentorInterface $profilMentorRepository)
    {
        $this->profilMentorRepository = $profilMentorRepository;
    }
    public function update(array $payload)
    {
        $user = Auth::user();
        $mentor = $this->profilMentorRepository->find($user->id);

        if (!$mentor) {
            throw new \Exception("Mentor tidak ditemukan");
        }

        // Jika ada file foto baru
        if (!empty($payload['foto']) && $payload['foto'] instanceof UploadedFile) {

            // Upload foto baru
            $path = UploadHelper::uploadImage(
                $payload['foto'],
                "mentor/{$mentor->id}"
            );

            // Hapus foto lama
            if (!empty($mentor->foto) && Storage::disk('public')->exists($mentor->foto)) {
                Storage::disk('public')->delete($mentor->foto);
            }

            $payload['foto'] = $path;
        }
        return $this->profilMentorRepository->update($payload);
    }
}