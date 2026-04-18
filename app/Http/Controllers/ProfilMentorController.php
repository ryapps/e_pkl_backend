<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Models\Mentor;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\MentorRequest;
use App\Http\Resources\ProfilMentorResource;
use App\Repositories\ProfilMentorRepository;
use App\Http\Handlers\ProfilMentorHandler;
use Symfony\Component\HttpFoundation\Response;

class ProfilMentorController extends Controller
{
    protected ProfilMentorRepository $profilMentorRepository;
    protected ProfilMentorHandler $profilMentorHandler;
    public function __construct(ProfilMentorRepository $profilMentorRepository, ProfilMentorHandler $profilMentorHandler)
    {
        $this->profilMentorRepository = $profilMentorRepository;
        $this->profilMentorHandler = $profilMentorHandler;
    }
    public function index()
    {
        try {
            $result = $this->profilMentorRepository->index();
            return Api::response(
                new ProfilMentorResource($result),
                'Berhasil mengambil data profil mentor.',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function update(MentorRequest $request)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            $result = $this->profilMentorHandler->update($payload);
            DB::commit();
            return Api::response(new ProfilMentorResource($result), 'Berhasil update data profil mentor.', Response::HTTP_OK);
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}