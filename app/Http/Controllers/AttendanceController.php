<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Handlers\AttendanceHandler;
use App\Http\Requests\IzinRequest;
use App\Http\Resources\IzinResource;
use App\Repositories\AttendanceRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AttendanceController extends Controller
{
    protected $repository;
    protected $handler;

    public function __construct(AttendanceRepository $repository, AttendanceHandler $handler)
    {
        $this->repository = $repository;
        $this->handler = $handler;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $filters = $request->all();
            $perPage = $request->get('per_page', 10);

            $data = $this->handler->getAllPermit($filters, $perPage);

            return Api::response(
                IzinResource::collection($data),
                'Berhasil mengambil semua data izin',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IzinRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $izin = $this->handler->permitSaveHandle($data);

            DB::commit();
            return Api::response(
                new IzinResource($izin),
                'Berhasil membuat izin',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    DB::beginTransaction();
    try {
        $data = $this->repository->show($id);

        if (!$data) {
            throw new \Exception('Data izin tidak ditemukan.');
        }

        $user = auth()->user();
        if ($user->hasRole('peserta') && $data->id_peserta !== $user->peserta->id) {
            throw new \Exception('Anda tidak memiliki akses untuk izin ini.');
        }

        DB::commit();

        return Api::response(
            new IzinResource($data),
            'Berhasil mengambil data izin',
            Response::HTTP_OK
        );
    } catch (\Throwable $th) {
        DB::rollBack(); // rollback jika ada exception
        return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
    }
}


    /**
     * Update the specified resource in storage.
     */
    public function update(IzinRequest $request, string $id)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $izin = $this->handler->approveHandle($data, $id);

            DB::commit();
            return Api::response(
                new IzinResource($izin),
                'Berhasil memperbarui status',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
