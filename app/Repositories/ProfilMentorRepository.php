<?php

namespace App\Repositories;

use App\Interfaces\ProfilMentorInterface;
use App\Models\Mentor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ProfilMentorRepository implements ProfilMentorInterface
{
    public function index()
    {
        $user = Auth::user();

        $mentor = Mentor::with([
            'user:id,nama,email,telepon,avatar',
            'divisi:id,nama',
        ])->where('id_user', $user->id)->first();

        if (!$mentor) {
            throw new \InvalidArgumentException("Mentor tidak ditemukan");
        }

        return $mentor;
    }

    public function find($id)
    {
        return Mentor::where('id_user', $id)->firstOrFail();
    }

    public function update(array $data)
    {
        $user = Auth::user();
        $mentor = $this->find($user->id);
        if (isset($data['nama']) || isset($data['email']) || isset($data['password']) || isset($data['telepon']) || isset($data['foto'])) {
            $mentor->user->update([
                'nama' => $data['nama'] ?? $mentor->user->nama,
                'email' => $data['email'] ?? $mentor->user->email,
                'password' => isset($data['password'])
                    ? bcrypt($data['password'])
                    : $mentor->user->password,
                'telepon' => $data['telepon'] ?? $mentor->user->telepon,
                'avatar' => $data['foto'] ?? $mentor->user->avatar
            ]);
        }
        $mentor->update($data);

        return $mentor;
    }
}
