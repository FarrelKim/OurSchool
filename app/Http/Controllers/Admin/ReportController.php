<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SekolahExport;
use App\Exports\SiswaExport;
use App\Exports\GuruExport;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman report
     */
    public function index()
    {
        $stats = [
            'sekolah' => Sekolah::count(),
            'siswa' => Siswa::count(),
            'guru' => Guru::count(),
        ];

        return view('admin.reports.index', compact('stats'));
    }

    /**
     * Export Data Sekolah ke Excel
     */
    public function exportSekolahExcel()
    {
        $filename = 'Laporan_Data_Sekolah_' . date('d-m-Y_H-i-s') . '.xlsx';
        return Excel::download(new SekolahExport, $filename);
    }

    /**
     * Export Data Sekolah ke PDF
     */
    public function exportSekolahPdf()
    {
        $sekolahs = Sekolah::with('desa.kecamatan.kabupaten.provinsi')->get();
        
        $pdf = Pdf::loadView('admin.reports.sekolah-pdf', compact('sekolahs'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download('Laporan_Data_Sekolah_' . date('d-m-Y_H-i-s') . '.pdf');
    }

    /**
     * Export Data Siswa ke Excel
     */
    public function exportSiswaExcel()
    {
        $filename = 'Laporan_Data_Siswa_' . date('d-m-Y_H-i-s') . '.xlsx';
        return Excel::download(new SiswaExport, $filename);
    }

    /**
     * Export Data Siswa ke PDF
     */
    public function exportSiswaPdf()
    {
        $siswas = Siswa::with('sekolah', 'kelas')->get();
        
        $pdf = Pdf::loadView('admin.reports.siswa-pdf', compact('siswas'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download('Laporan_Data_Siswa_' . date('d-m-Y_H-i-s') . '.pdf');
    }

    /**
     * Export Data Guru ke Excel
     */
    public function exportGuruExcel()
    {
        $filename = 'Laporan_Data_Guru_' . date('d-m-Y_H-i-s') . '.xlsx';
        return Excel::download(new GuruExport, $filename);
    }

    /**
     * Export Data Guru ke PDF
     */
    public function exportGuruPdf()
    {
        $gurus = Guru::with('sekolah')->get();
        
        $pdf = Pdf::loadView('admin.reports.guru-pdf', compact('gurus'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download('Laporan_Data_Guru_' . date('d-m-Y_H-i-s') . '.pdf');
    }
}
