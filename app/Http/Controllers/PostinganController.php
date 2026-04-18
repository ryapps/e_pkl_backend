<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Handlers\PostinganHandler;
use Illuminate\Http\Request;
use App\Services\PostinganService;
use Illuminate\Support\Facades\DB;
use App\Interfaces\PostinganInterface;
use App\Http\Requests\PostinganRequest;
use App\Http\Resources\PostinganResource;
use App\Http\Requests\PostinganFilterRequest;
use Symfony\Component\HttpFoundation\Response;

class PostinganController extends Controller
{
    private PostinganHandler $handler;
    private PostinganInterface $repository;

    public function __construct(PostinganHandler $handler, PostinganInterface $repository)
    {
        $this->handler = $handler;
        $this->repository = $repository;
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'search',
            'sort_by',
            'sort_direction',
            'date_from',
            'date_to',
            'per_page',
        ]);
        try {
            $data = $this->repository->getWithFilters($filters);

            if ($data->isEmpty()) {
                return Api::response(
                    [],
                    'Data postingan tidak tersedia.',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                PostinganResource::collection($data),
                'Berhasil mengambil semua postingan.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // GET /posts/filter
    public function filter(PostinganFilterRequest $request)
    {
        try {
            $from   = $request->input('tanggal_from');
            $to     = $request->input('tanggal_to');
            $tag    = $request->input('tag');
            $offset = (int) $request->input('offset', 0);
            $limit  = (int) $request->input('limit', 10);

            $result = $this->handler->listWithFilters($from, $to, $tag, $offset, $limit);

            if ($result['total'] === 0) {
                return Api::response(
                    [
                        'data' => [],
                        'meta' => [
                            'offset' => $offset,
                            'limit'  => $limit,
                            'total'  => 0,
                        ]
                    ],
                    'Data postingan tidak tersedia.',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                [
                    'data' => PostinganResource::collection($result['data']),
                    'meta' => [
                        'offset' => $offset,
                        'limit'  => $limit,
                        'total'  => $result['total'],
                    ]
                ],
                'Berhasil mengambil data postingan dengan filter.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // (opsional) GET /posts/{id}
    public function show(string $id)
    {
        try {
            $post = $this->repository->show($id);

            if (!$post) {
                return Api::response(
                    null,
                    'Data postingan tidak ditemukan.',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                PostinganResource::make($post),
                'Detail postingan',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // POST /posts
    public function store(PostinganRequest $request)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            $post = $this->handler->simpanPostingan($payload);
            DB::commit();
            return Api::response(
                new PostinganResource($post),
                'Postingan berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal membuat postingan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // PUT/PATCH /posts/{id}
    public function update(PostinganRequest $request, string $id)
    {
        $payload = $request->validated();
        
        DB::beginTransaction();
        try {
            $post = $this->repository->show($id);

            if (!$post) {
                return Api::response(
                    null,
                    'Data postingan tidak ditemukan.',
                    Response::HTTP_NOT_FOUND
                );
            }
            $post = $this->handler->simpanPostingan($payload, true, $id);
            DB::commit();

            return Api::response(
                PostinganResource::make($post),
                'Postingan berhasil diperbarui.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollback();
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // DELETE /posts/{id}
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $post = $this->repository->show($id);

            if (!$post) {
                return Api::response(
                    null,
                    'Data postingan tidak ditemukan.',
                    Response::HTTP_NOT_FOUND
                );
            }
            $this->repository->delete($id);
            DB::commit();

            return Api::response(
                null,
                'Postingan berhasil dihapus.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollback();
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}
