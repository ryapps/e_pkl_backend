<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Api;
use App\Http\Handlers\JurnalHandler;
use Symfony\Component\HttpFoundation\Response;

class ExportSuratController extends Controller
{
    protected $handler;

    public function __construct(JurnalHandler $handler)
    {
        $this->handler = $handler;
    }

    public function exportExcel()
    {
        try {
            return $this->handler->exportExcel();
        } catch (Exception $e) {
            return Api::response(
                null,
                'Gagal export surat: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function exportPdf()
    {
        try {
            return $this->handler->exportPdf();
        } catch (Exception $e) {
            return Api::response(
                null,
                'Gagal export surat: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}
