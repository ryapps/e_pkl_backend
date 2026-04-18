<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Models\Rfid;
use Illuminate\Http\Request;
use App\Interfaces\RfidInterface;
use App\Http\Handlers\RfidHandler;
use App\Http\Requests\RfidRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\RfidResource;
use App\Http\Resources\RfidDetailresource;
use Symfony\Component\HttpFoundation\Response;

class RfidController extends Controller
{
    private RfidHandler $rfidHandler;
    private RfidInterface $rfidRepository;

    /**
     * Display a listing of the resource.
     */
    public function __construct(RfidHandler $rfidHandler, RfidInterface $rfidRepository)
    {
        $this->rfidHandler = $rfidHandler;
        $this->rfidRepository = $rfidRepository;
    }
    public function index(Request $request)
    {
        // nerapin filter pada saat pengambilan data
        try {
            $filters = $request->only([
                'search',
                'sort_by',
                'sort_direction',
                'selesai_from',
                'selesai_to',
                // New relation filtering parameters
                'date_relation',
                'date_column',
                'date_from',
                'date_to',
                'sort_relation',
                'sort_column',
            ]);
            $rfids = $this->rfidHandler->getRfid($filters);
            return Api::response(RfidDetailresource::collection($rfids), 'Berhasil mengambil semua data RFID.', Response::HTTP_OK, PaginateHelper::getPaginate($rfids));
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RfidRequest $request)
    {
        // validasi input menggunakan RfidRequest
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            $rfid = $this->rfidHandler->simpanRfid($payload);
            DB::commit();
            return Api::response(RfidResource::make($rfid), 'Data RFID berhasil ditambahkan.', Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Rfid $rfid)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rfid $rfid)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RfidRequest $request, string $id)
    {
        // validasi input menggunakan RfidRequest
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            $rfid = $this->rfidRepository->update($id, $payload);
            DB::commit();
            return Api::response(
                new RfidResource($rfid),
                'Data RFID berhasil diperbarui.',
                Response::HTTP_OK
                );
                
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try{
            $rfid = $this->rfidRepository->delete($id);
            DB::commit();
            return Api::response(RfidResource::make($rfid), 'Data RFID berhasil dihapus.', Response::HTTP_OK);
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}