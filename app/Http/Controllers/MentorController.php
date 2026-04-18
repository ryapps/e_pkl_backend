<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Requests\AddSiswaBimbinganRequest;
use App\Http\Requests\PindahDivisiMentorRequest;
use App\Http\Resources\DetailMentorResource;
use App\Interfaces\PesertaInterface;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use Illuminate\Support\Facades\DB;
use App\Interfaces\MentorInterface;
use App\Http\Handlers\MentorHandler;
use App\Http\Requests\MentorRequest;
use App\Http\Resources\MentorResource;
use App\Http\Resources\MentorAllResource;
use App\Models\Mentor;
use Symfony\Component\HttpFoundation\Response;

class MentorController extends Controller
{
    private MentorHandler $mentorHandler;
    private MentorInterface $mentorRepo;
    private PesertaInterface $pesertaRepo;

    public function __construct(
        MentorHandler $mentorHandler,
        MentorInterface $mentorRepo,
        PesertaInterface $pesertaRepo
    ) {
        $this->mentorHandler = $mentorHandler;
        $this->mentorRepo = $mentorRepo;
        $this->pesertaRepo = $pesertaRepo;
    }

    /**
     * get all mentors, filterable by id_cabang, search by name, paginate, and include divisi name
     */
    public function index(Request $request)
    {
        try {
            // ambil semua filter dari request
            $filters = $request->all(); 
            // tentukan jumlah data per halaman, default 10
            $perPage = $request->get('per_page', 10); 

            // panggil repository untuk ambil data mentor sesuai filter dan pagination
            $mentors = $this->mentorRepo->getAllMentor($filters, $perPage);

            // mapping data ke resource
            $data['mentors'] = MentorAllResource::collection($mentors); 
            // buat pagination
            $pagination = PaginateHelper::getPaginate($mentors);

            // kembalikan response sukses
            return Api::response(
                $data,
                'Berhasil mengambil semua data mentor',
                Response::HTTP_OK,
                $pagination
            );
        } catch (\Throwable $th) {
            // jika terjadi error
            return Api::response(
                null,
                'Gagal mengambil data mentor: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * create a new mentor
     */
    public function store(MentorRequest $request)
    {
        $data = $request->validated();
        try {
            $mentor = $this->mentorHandler->createMentor($data);
            if (!$mentor) {
                return Api::response(null, 'Gagal membuat mentor', Response::HTTP_BAD_REQUEST);
            }
            return Api::response(
                new MentorResource($mentor),
                'mentor berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {

            // jika terjadi error
            DB::rollBack();
            return Api::response(
                null,
                'Gagal membuat mentor: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * show mentor by id
     */
    public function show(Request $request, string $id)
    {
        // untuk filter
        $filters = $request->all();
        $perPage = $request->get('per_page', 10);

        try {
            // ambil data mentor berdasarkan id
            $mentor = $this->mentorHandler->detailMentor($id, $filters, $perPage);

            // kembalikan response sukses
            return Api::response(
                new DetailMentorResource($mentor),
                'Mentor berhasil ditemukan',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($mentor['siswa']),
            );
        } catch (\Throwable $th) {
            // jika mentor tidak ditemukan
            return Api::response(
                null,
                'Mentor tidak ditemukan: ' . $th->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    /**
     * update mentor by id
     */
    public function update(MentorRequest $request, string $id)
    {
        // validasi data yang masuk
        $mentor = $request->validated();
        DB::beginTransaction();

        try {
            // panggil handler untuk update mentor
            $updated = $this->mentorHandler->updateMentor($id, $mentor);

            DB::commit();
            
            // kembalikan response sukses
            return Api::response(
                new MentorResource($updated),
                'Mentor berhasil diupdate',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
    
            DB::rollBack();
            // jika terjadi error saat update
            return Api::response(
                null,
                'Gagal mengupdate data mentor: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * delete mentor by id
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            // panggil handler untuk hapus mentor
            $this->mentorHandler->deleteMentor($id);

            DB::commit();
            // kembalikan response sukses
            return Api::response(
                true,
                'Berhasil menghapus mentor',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            // jika terjadi error saat hapus
            return Api::response(
                false,
                'Gagal menghapus data mentor: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function tambahSiswa(AddSiswaBimbinganRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            // panggil handler untuk tambah siswa magang
            $data = $this->mentorHandler->addSiswaBimbingan($validated);

            DB::commit();
            // kembalikan response sukses
            return Api::response(
                $data,
                'Berhasil menambahkan siswa',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            // jika terjadi error saat hapus
            return Api::response(
                false,
                'Gagal menambahkan siswa: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function pindahDivisi(PindahDivisiMentorRequest $request, $id)
{
    $validated = $request->validated();

    DB::beginTransaction();
    try {
        $peserta = $this->pesertaRepo->find($id);

        $validated['id_mentor'] = $validated['id_mentor'] ?? $peserta->id_mentor;

        // urutan parameter yg benar
        $this->pesertaRepo->updateDivisi($peserta, $validated);

        DB::commit();

        return Api::response(
            true,
            'Berhasil memindahkan divisi siswa',
            Response::HTTP_OK
        );
    } catch (\Throwable $th) {
        DB::rollBack();

        return Api::response(
            false,
            'Gagal memindahkan divisi siswa: ' . $th->getMessage(),
            Response::HTTP_BAD_REQUEST
        );
    }
}

}