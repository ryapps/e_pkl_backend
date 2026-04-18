<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

//Export data surat penerimaan ke excel
class SuratPenerimaanExport implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
{
    // Dta yang akan di export
    protected $suratData;

    // Terima data dari controller
    public function __construct($suratData)
    {
        $this->suratData = collect($suratData);
    }

    // Isi data Excel
    // public function collection()
    // {
    //     return $this->suratData->map(function ($item) {
    //         return [
    //             'Nama' => $item->peserta->user->nama ?? '-',
    //             'No Surat' => $item->no_surat ?? '-',
    //             'Jenis' => $item->peserta->magang->lowongan->divisi->nama ?? '-',
    //             'Selesai Magang' => $item->peserta->magang->selesai ?? '-',
    //         ];
    //     });
    // }
    public function collection()
    {
        return $this->suratData->map(function ($item) {
            static $number = 1;
            return [
            'Nomor'          => $number++,
            'Nama'           => $item->nama,
            'Jurusan'        => $item->jurusan,
            'Nomer Surat'    => $item->nomer_surat,
            'Selesai Magang' => $item->selesai_magang,
            ];
        });
    }

    //Header kolom
    public function headings(): array
    {
        return [
            'Nomor',
            'Nama',
            'Nomer Surat',
            'Jurusan',
            'Selesai Magang'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 25,
            'C' => 20,
            'D' => 18,
            'E' => 18,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A:E')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A:E')->getAlignment()->setWrapText(true);
        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        return [
            // Header bold + center
            1 => [
                'font' => ['bold' => true]
            ],
        ];
    }
}
