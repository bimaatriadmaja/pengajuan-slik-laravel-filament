<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PermohonanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $records;

    public function __construct($records)
    {
        $this->records = $records;
    }

    public function collection()
    {
        return $this->records;
    }

    public function headings(): array
    {
        return [
            'Tanggal Permintaan',
            'No Registrasi',
            'NIK',
            'Nama Debitur',
            'Tujuan',
            'Keterangan',
            'TTL',
            'Status',
            'Diajukan Oleh',
            'Kantor Cabang',
        ];
    }

    public function map($record): array
    {
        return [
            $record->created_at,
            $record->no_registrasi,
            "'" . $record->nik,
            $record->nama_debitur,
            $record->tujuan,
            $record->keterangan,
            $record->ttl,
            $record->status,
            optional($record->user)->name,
            optional($record->user)->cabang,
        ];
    }
}
