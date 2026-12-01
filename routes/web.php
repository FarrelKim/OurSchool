<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SekolahController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Public\DetailController;
use App\Http\Controllers\Public\DashboardController;
use App\Models\Kecamatan;
use App\Http\Controllers\AdminController;

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/sekolah/tambah', [AdminController::class, 'create'])->name('admin.sekolah.create');
    Route::post('/sekolah/store', [AdminController::class, 'store'])->name('admin.sekolah.store');
    
    // Route Baru: Edit dan Delete
    Route::get('/sekolah/edit/{id}', [AdminController::class, 'edit'])->name('admin.sekolah.edit');
    Route::put('/sekolah/update/{id}', [AdminController::class, 'update'])->name('admin.sekolah.update');
    Route::delete('/sekolah/delete/{id}', [AdminController::class, 'destroy'])->name('admin.sekolah.delete');
});
    // Nanti kita tambah route CRUD di sini

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Halaman Daftar Sekolah
Route::get('/sekolah', [DetailController::class, 'index'])->name('public.sekolah');

// Halaman Detail Sekolah
Route::get('/detail/{id}', [DetailController::class, 'show'])->name('sekolah.detail');

//PUBLIC ROUTES (TANPA LOGIN)


Route::get('/', function () {
    $kecamatans = Kecamatan::all();
    return view('public.dashboard', compact('kecamatans'));
})->name('public.dashboard');

// Endpoint untuk mengambil daftar desa berdasarkan kecamatan (dipakai oleh AJAX di public.dashboard)
Route::get('/get-desa/{kecamatanId}', function ($kecamatanId) {
    $desas = App\Models\Desa::where('kecamatan_id', $kecamatanId)->get();
    return response()->json($desas);
});

// Endpoint kecil untuk mendapatkan info desa (dipakai saat edit untuk mengetahui kecamatan asal)
Route::get('/desa-info/{desaId}', function ($desaId) {
    $desa = App\Models\Desa::select('id', 'desa', 'kecamatan_id')->where('id', $desaId)->first();
    return response()->json($desa);
});

// Halaman Peta Sekolah
Route::get('/peta', [DetailController::class, 'map'])->name('public.map');

// API untuk mendapatkan data sekolah (untuk peta)
Route::get('/api/sekolah-locations', [DetailController::class, 'getSchoolLocations'])->name('api.sekolah.locations');

Route::get('/informasi', function () {
    return view('public.informasi');
})->name('public.informasi');

Route::get('/detail', function () {
    return view('public.detail');
})->name('public.detail');


// Route untuk mendapatkan desa berdasarkan kecamatan (AJAX)
Route::get('/get-desa/{kecamatan_id}', [SekolahController::class, 'getDesa']);

// AJAX endpoint for jurusans (accessible without auth for admin area)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/ajax/jurusans/{sekolahId}', function ($sekolahId) {
        $jurusans = \App\Models\Jurusan::where('sekolah_id', $sekolahId)
            ->orderBy('jurusan')
            ->get(['id', 'jurusan']);

        return response()->json($jurusans);
    })->name('ajax.jurusans');

    Route::get('/ajax/sekolah/{sekolahId}', function ($sekolahId) {
        $sekolah = \App\Models\Sekolah::find($sekolahId);
        if (!$sekolah) {
            return response()->json(['error' => 'Sekolah tidak ditemukan'], 404);
        }

        $jurusans = \App\Models\Jurusan::where('sekolah_id', $sekolahId)
            ->orderBy('jurusan')
            ->get(['id', 'jurusan']);

        return response()->json([
            'jenjang' => $sekolah->jenjang,
            'needsJurusan' => $sekolah->needsJurusan(),
            'jurusans' => $jurusans,
        ]);
    })->name('ajax.sekolah');
});

//ADMIN ROUTES (BREEZE - WAJIB LOGIN)

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');

        Route::get('/sekolahs/{sekolah}/detail', [SekolahController::class, 'detailEdit'])
            ->name('sekolahs.detail');
        Route::post('/sekolahs/{sekolah}/toggle-favorite', [SekolahController::class, 'toggleFavorite'])
            ->name('sekolahs.toggle-favorite');
        Route::resource('sekolahs', SekolahController::class);
        
        // Nested routes untuk detail items
        Route::post('/sekolahs/{sekolah}/jurusans', [\App\Http\Controllers\Admin\JurusanController::class, 'store'])->name('jurusans.store');
        Route::get('/sekolahs/{sekolah}/jurusans/{jurusan}/edit', [\App\Http\Controllers\Admin\JurusanController::class, 'edit'])->name('jurusans.edit');
        Route::put('/sekolahs/{sekolah}/jurusans/{jurusan}', [\App\Http\Controllers\Admin\JurusanController::class, 'update'])->name('jurusans.update');
        Route::delete('/sekolahs/{sekolah}/jurusans/{jurusan}', [\App\Http\Controllers\Admin\JurusanController::class, 'destroy'])->name('jurusans.destroy');
        Route::get('/sekolahs/{sekolah}/jurusans/create', [\App\Http\Controllers\Admin\JurusanController::class, 'create'])->name('jurusans.create');
        
        Route::post('/sekolahs/{sekolah}/prestasis', [\App\Http\Controllers\Admin\PrestasiController::class, 'store'])->name('prestasis.store');
        Route::get('/sekolahs/{sekolah}/prestasis/{prestasi}/edit', [\App\Http\Controllers\Admin\PrestasiController::class, 'edit'])->name('prestasis.edit');
        Route::put('/sekolahs/{sekolah}/prestasis/{prestasi}', [\App\Http\Controllers\Admin\PrestasiController::class, 'update'])->name('prestasis.update');
        Route::delete('/sekolahs/{sekolah}/prestasis/{prestasi}', [\App\Http\Controllers\Admin\PrestasiController::class, 'destroy'])->name('prestasis.destroy');
        Route::get('/sekolahs/{sekolah}/prestasis/create', [\App\Http\Controllers\Admin\PrestasiController::class, 'create'])->name('prestasis.create');
        
        Route::post('/sekolahs/{sekolah}/fasilitas', [\App\Http\Controllers\Admin\FasilitasController::class, 'store'])->name('fasilitas.store');
        Route::get('/sekolahs/{sekolah}/fasilitas/{fasilitas}/edit', [\App\Http\Controllers\Admin\FasilitasController::class, 'edit'])->name('fasilitas.edit');
        Route::put('/sekolahs/{sekolah}/fasilitas/{fasilitas}', [\App\Http\Controllers\Admin\FasilitasController::class, 'update'])->name('fasilitas.update');
        Route::delete('/sekolahs/{sekolah}/fasilitas/{fasilitas}', [\App\Http\Controllers\Admin\FasilitasController::class, 'destroy'])->name('fasilitas.destroy');
        Route::get('/sekolahs/{sekolah}/fasilitas/create', [\App\Http\Controllers\Admin\FasilitasController::class, 'create'])->name('fasilitas.create');
        
        Route::post('/sekolahs/{sekolah}/ekstrakurikulers', [\App\Http\Controllers\Admin\EkstrakurikulerController::class, 'store'])->name('ekstrakurikulers.store');
        Route::get('/sekolahs/{sekolah}/ekstrakurikulers/{ekstrakurikuler}/edit', [\App\Http\Controllers\Admin\EkstrakurikulerController::class, 'edit'])->name('ekstrakurikulers.edit');
        Route::put('/sekolahs/{sekolah}/ekstrakurikulers/{ekstrakurikuler}', [\App\Http\Controllers\Admin\EkstrakurikulerController::class, 'update'])->name('ekstrakurikulers.update');
        Route::delete('/sekolahs/{sekolah}/ekstrakurikulers/{ekstrakurikuler}', [\App\Http\Controllers\Admin\EkstrakurikulerController::class, 'destroy'])->name('ekstrakurikulers.destroy');
        Route::get('/sekolahs/{sekolah}/ekstrakurikulers/create', [\App\Http\Controllers\Admin\EkstrakurikulerController::class, 'create'])->name('ekstrakurikulers.create');
        
        Route::post('/sekolahs/{sekolah}/galeris', [\App\Http\Controllers\Admin\GaleriController::class, 'store'])->name('galeris.store');
        Route::get('/sekolahs/{sekolah}/galeris/{galeri}/edit', [\App\Http\Controllers\Admin\GaleriController::class, 'edit'])->name('galeris.edit');
        Route::put('/sekolahs/{sekolah}/galeris/{galeri}', [\App\Http\Controllers\Admin\GaleriController::class, 'update'])->name('galeris.update');
        Route::delete('/sekolahs/{sekolah}/galeris/{galeri}', [\App\Http\Controllers\Admin\GaleriController::class, 'destroy'])->name('galeris.destroy');
        Route::get('/sekolahs/{sekolah}/galeris/create', [\App\Http\Controllers\Admin\GaleriController::class, 'create'])->name('galeris.create');
        
        Route::resource('siswas', \App\Http\Controllers\Admin\SiswaController::class);
        Route::resource('gurus', GuruController::class);

        // Reports Routes
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/sekolah/excel', [ReportController::class, 'exportSekolahExcel'])->name('reports.sekolah-excel');
        Route::get('/reports/sekolah/pdf', [ReportController::class, 'exportSekolahPdf'])->name('reports.sekolah-pdf');
        Route::get('/reports/siswa/excel', [ReportController::class, 'exportSiswaExcel'])->name('reports.siswa-excel');
        Route::get('/reports/siswa/pdf', [ReportController::class, 'exportSiswaPdf'])->name('reports.siswa-pdf');
        Route::get('/reports/guru/excel', [ReportController::class, 'exportGuruExcel'])->name('reports.guru-excel');
        Route::get('/reports/guru/pdf', [ReportController::class, 'exportGuruPdf'])->name('reports.guru-pdf');
        
        // User Management - hanya untuk super_admin (role admin tidak dapat akses)
        Route::middleware('super_admin')->group(function () {
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        });
});


//AUTH ROUTES (LOGIN, REGISTER, LOGOUT)

require __DIR__.'/auth.php';


