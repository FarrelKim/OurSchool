<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SiswaExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Siswa::with('sekolah')
            ->get()
            ->map(function($siswa, $index) {
                return [
                    $index + 1,
                    $siswa->nama,
                    $siswa->nisn ?? '-',
                    $siswa->nis ?? '-',
                    $siswa->jenis_kelamin ?? '-',
                    $siswa->tempat_lahir ?? '-',
                    $siswa->tanggal_lahir ?? '-',
                    $siswa->agama ?? '-',
                    $siswa->sekolah?->nama ?? '-',
                    $siswa->kelas ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'NISN',
            'NIS',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Sekolah',
            'Kelas',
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
