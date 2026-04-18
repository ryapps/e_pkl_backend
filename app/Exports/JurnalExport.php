<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class JurnalExport implements FromCollection, WithMapping, WithHeadings
{
    public function __construct(private Collection $data) 
    {
        $this->data;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return $this->data;
    }

    /**
     * Mapping baris Excel (URUTAN KOLOM)
     */
    public function map($item): array
    {
        return [
            $item->number,                               // Number
            $item->peserta?->user?->nama ?? '-',         // Name
            $item->tanggal ?? '-',                       // Tanggal
            $item->peserta->sekolah ?? '-',                     // Sekolah
            $item->status_jurnal ?? '-',              // Status
        ];
    }

    public function headings(): array
    {
        return [
            'Nomor',
            'Nama',
            'Tanggal',
            'asal_sekolah',
            'Status',
        ];
    }
}
