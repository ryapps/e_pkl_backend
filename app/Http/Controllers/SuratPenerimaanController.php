<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Helpers\PaginateHelper;
use Illuminate\Support\Facades\DB;
use App\Http\Handlers\SuratPenerimaanHandler;
use App\Http\Requests\SuratPenerimaanRequest;
use App\Http\Resources\SuratPenerimaanResource;
use App\Repositories\SuratPenerimaanRepository;
use App\Http\Handlers\ExportSuratPenerimaanHandler;
use App\Http\Resources\SuratPenerimaanDetailResource;

class SuratPenerimaanController extends Controller
{

    protected $repository;
    protected $export;
    protected $handler;

    public function __construct(SuratPenerimaanRepository $repository, ExportSuratPenerimaanHandler $export, SuratPenerimaanHandler $handler)
    {
        $this->repository = $repository;
        $this->export = $export;
        $this->handler = $handler;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->only([
            'search',
            'nama',
            'date_from',
            'date_to',
            'sort_by',
            'sort_direction',
            'jurusan',
        ]);

        $data = $this->repository->getAll($filters, $perPage);
        try {
            $data = $this->repository->getAll($filters, $perPage);
            DB::commit();
            return Api::response(
                SuratPenerimaanResource::collection($data),
                'Surat berhasil diambil',
                200,
                PaginateHelper::getPaginate($data),
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(SuratPenerimaanRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $data = $this->handler->createWithIdCabangIdPerusahaan($request->user(), $request->validated());
            DB::commit();
            return Api::response(
                new SuratPenerimaanResource($data),
                'Surat berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function show(string $id)
    {
        try {
            $data = $this->repository->getDetail($id);
            DB::commit();
            return Api::response(
                new SuratPenerimaanDetailResource($data),
                'Surat berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }



    public function exportExcel(Request $request) //untuk export excel
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->export->exportExcel($filters, $perPage);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function exportPDF(Request $request) //untuk export pdf
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->export->exportPDF($filters, $perPage);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }


    // getbyauth
    public function mySurat()
    {
        try {
            $data = $this->repository->getByAuth();
            return Api::response(
                $data,
                'Data Surat Penerimaan Berhasil Di Ambil',
                Response::HTTP_OK
            );
            } catch (\Exception $e){
                return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
            }
        }

    public function detailPDF(string $id) //untuk export pdf
    {
        try {
            return $this->export->detailExport($id);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
