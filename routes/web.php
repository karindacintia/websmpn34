<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\EkstrakulikulerController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\KelulusanController;
use App\Http\Controllers\BkController;
use App\Http\Controllers\AbsensiController;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Berita;
use App\Models\Agenda;


Route::get('/', function () {

    $siswaCount  = Siswa::count();
    $guruCount   = Guru::count();
    $beritaCount = Berita::count();
    $agendaCount = Agenda::count();

    $beritaTerbaru = Berita::latest()->take(3)->get();

    return view('home', compact(
        'siswaCount',
        'guruCount',
        'beritaCount',
        'agendaCount',
        'beritaTerbaru'
    ));

})->name('home');


Route::resource('profil', ProfilController::class);
Route::resource('agenda', AgendaController::class);
Route::resource('siswa', SiswaController::class);
Route::resource('guru', GuruController::class);
Route::resource('berita', BeritaController::class)
    ->parameters(['berita' => 'berita']); 
Route::resource('fasilitas', FasilitasController::class);
Route::resource('ekstrakulikuler', EkstrakulikulerController::class);

Route::resource('arsip', ArsipController::class);
Route::get('/arsip-download/{id}', function ($id) {
    $arsip = \App\Models\Arsip::findOrFail($id);

    $path = storage_path('app/public/' . $arsip->file);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->download($path);
})->name('arsip.download');

Route::get('/kelulusan', [KelulusanController::class, 'index'])
    ->name('kelulusan.index');
Route::post('/kelulusan/cari', [KelulusanController::class, 'cari'])
    ->name('kelulusan.cari');

Route::resource('bk', BkController::class);
Route::resource('absensi', AbsensiController::class);
