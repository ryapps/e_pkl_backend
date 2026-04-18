<?php

namespace App\Http\Controllers;

use App\Http\Requests\JurusanRequest;
use App\Models\Jurusan;
use App\Services\JurusanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\Api;
use Symfony\Component\HttpFoundation\Response; 



class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private JurusanService $jurusanService;
    public function __construct(JurusanService $jurusanService)
    {
        $this->jurusanService = $jurusanService;
    }
    public function index()
    {
        return $this->jurusanService->getMajors();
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
    public function store(JurusanRequest $request)
    {
        return $this->jurusanService->createMajor($request->validated());
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return $this->jurusanService->getMajorById($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurusan $jurusan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    DB::beginTransaction();
    try {
        $data = $request->all();

        $result = $this->jurusanService->updateMajor($id, $data);

        DB::commit(); 
        return Api::response(
            $result,
            'Berhasil memperbarui data jurusan',
            Response::HTTP_OK
        );
    } catch (\Throwable $th) {
        DB::rollBack(); // rollback jika ada error
        return Api::response(
            null,
            'Gagal memperbarui data jurusan: ' . $th->getMessage(),
            Response::HTTP_BAD_REQUEST
        );
    }
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {      
        return $this->jurusanService->deleteMajor($id);
    }
}
