<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Guru::with('sekolah')
            ->get()
            ->map(function($guru, $index) {
                return [
                    $index + 1,
                    $guru->nama,
                    $guru->nip ?? '-',
                    $guru->nuptk ?? '-',
                    $guru->jenis_kelamin ?? '-',
                    $guru->tempat_lahir ?? '-',
                    $guru->tanggal_lahir ?? '-',
                    $guru->agama ?? '-',
                    $guru->bidang_studi ?? '-',
                    $guru->jabatan ?? '-',
                    $guru->sekolah?->nama ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Guru',
            'NIP',
            'NUPTK',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Bidang Studi',
            'Jabatan',
            'Sekolah',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '3b82f6']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }
}
