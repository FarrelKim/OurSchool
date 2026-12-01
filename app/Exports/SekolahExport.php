<?php

namespace App\Exports;

use App\Models\Sekolah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SekolahExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Sekolah::with('desa.kecamatan.kabupaten.provinsi')
            ->get()
            ->map(function($sekolah, $index) {
                return [
                    $index + 1,
                    $sekolah->nama,
                    $sekolah->npsn,
                    $sekolah->jenjang,
                    $sekolah->status,
                    $sekolah->alamat,
                    $sekolah->desa?->desa ?? '-',
                    $sekolah->desa?->kecamatan?->kecamatan ?? '-',
                    $sekolah->desa?->kecamatan?->kabupaten?->kabupaten ?? '-',
                    $sekolah->desa?->kecamatan?->kabupaten?->provinsi?->provinsi ?? '-',
                    $sekolah->no_telp ?? '-',
                    $sekolah->email ?? '-',
                    $sekolah->website ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Sekolah',
            'NPSN',
            'Jenjang',
            'Status',
            'Alamat',
            'Desa',
            'Kecamatan',
            'Kabupaten',
            'Provinsi',
            'Telepon',
            'Email',
            'Website',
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
