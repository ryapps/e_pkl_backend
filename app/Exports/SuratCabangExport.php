<?php

namespace App\Exports;

use App\Models\SuratPeringatan;
use App\Http\Resources\SuratPeringatanCabangResource;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SuratCabangExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data = null)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $collection = $this->data ?? SuratPeringatan::all();
        return collect(SuratPeringatanCabangResource::collection($collection))->map(function ($item) {
            return [
                'number'        => $item['number'],
                'nama'          => $item['nama'],
                'sekolah'       => $item['sekolah'],
                'keterangan_sp' => $item['keterangan_sp'],
                'status_sp'     => $item['status_sp'],
                'tanggal'       => $item['tanggal'],
            ];
        });
    }

    public function headings(): array
    {
        return ['Number', 'Nama', 'Sekolah', 'Keterangan SP', 'Status SP', 'Tanggal'];
    }
}
