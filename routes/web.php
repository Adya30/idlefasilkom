<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AjaxController;
use App\Http\Controllers\Admin\ExportExcelController;
use App\Http\Controllers\Admin\KompetisiFinal;
use App\Http\Controllers\Admin\KompetisiPenyisihan1;
use App\Http\Controllers\Admin\KompetisiPenyisihan2;
use App\Http\Controllers\Admin\MailController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostImageController;
use App\Http\Controllers\Admin\TimController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KompetisiController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [HomeController::class, 'berita'])->name('berita.index');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::post('/faq/ask', [HomeController::class, 'ask'])->middleware('throttle:20,1')->name('faq.ask');

// Registrasi akun admin publik ditutup. Akun admin hanya dibuat oleh pengelola.
Auth::routes(['register' => false]);

Route::get('/post/{post}', [PostController::class, 'show'])->name('post.show');

Route::get('/kompetisi/{kategori}', [KompetisiController::class, 'getPagesByCategory'])->name('kompetisi.index');
Route::post('/kompetisi/{kategori}/store', [KompetisiPenyisihan1::class, 'store'])->middleware('throttle:10,1')->name('kompetisi.store');
Route::get('/kompetisi/{kategori}/peserta', [KompetisiController::class, 'getPesertasByCategory'])->name('kompetisi.peserta');

Route::get('/submit/{token}', [SubmissionController::class, 'getPageSubmit'])->name('kompetisi.submit.index');
Route::post('/submit/{token}', [SubmissionController::class, 'submitFile'])->middleware('throttle:20,1')->name('kompetisi.submit.store');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('chpwd', [AdminController::class, 'ChangePassword'])->name('chpwd');
    Route::post('chpwd', [AdminController::class, 'PostPassword'])->name('post.chpwd');
    Route::post('kategori/toggle/{kategori}', [AdminController::class, 'toggleKategoriStatus'])->name('kategori.toggle');
    Route::post('kategori/toggle-all', [AdminController::class, 'toggleAllKategoriStatus'])->name('kategori.toggle-all');

    Route::resource('peserta', PesertaController::class)->parameters(['peserta' => 'peserta']);
    Route::resource('mahasiswa', PesertaController::class)->parameters(['mahasiswa' => 'peserta']);
    Route::resource('tim', TimController::class);
    Route::post('tim/star/{tim}', [TimController::class, 'tandai'])->name('tim.tandai');
    Route::resource('post-image', PostImageController::class);

    Route::get('penyisihan-1/set-nilai', [KompetisiPenyisihan1::class, 'getSetNilaiPages'])->name('penyisihan-1.set-nilai');
    Route::get('penyisihan-2/set-nilai', [KompetisiPenyisihan2::class, 'getSetNilaiPages'])->name('penyisihan-2.set-nilai');
    Route::get('final/set-nilai', [KompetisiFinal::class, 'getSetNilaiPages'])->name('final.set-nilai');
    Route::post('penyisihan-1/destroy/{tim}', [KompetisiPenyisihan1::class, 'destroy'])->name('tim.destroy');

    Route::middleware('ormawa')->group(function () {
        Route::post('penyisihan-1/store/{kategori}', [KompetisiPenyisihan1::class, 'store'])->name('penyisihan-1.store');
        Route::post('penyisihan-1/update/{kategori}', [KompetisiPenyisihan1::class, 'update'])->name('penyisihan-1.update');
        Route::get('penyisihan-1/{kategori}', [KompetisiPenyisihan1::class, 'index'])->name('penyisihan-1.index');

        Route::post('penyisihan-2/down/{kategori}/{tim}', [KompetisiPenyisihan2::class, 'destroy'])->name('penyisihan-2.destroy');
        Route::get('penyisihan-2/create/{kategori}', [KompetisiPenyisihan2::class, 'create'])->name('penyisihan-2.create');
        Route::post('penyisihan-2/store/{kategori}', [KompetisiPenyisihan2::class, 'store'])->name('penyisihan-2.store');
        Route::get('penyisihan-2/{kategori}', [KompetisiPenyisihan2::class, 'index'])->name('penyisihan-2.index');

        Route::post('final/down/{kategori}/{tim}', [KompetisiFinal::class, 'destroy'])->name('final.destroy');
        Route::get('final/create/{kategori}', [KompetisiFinal::class, 'create'])->name('final.create');
        Route::post('final/store/{kategori}', [KompetisiFinal::class, 'store'])->name('final.store');
        Route::get('final/gugur/{kategori}', [KompetisiFinal::class, 'createGugur'])->name('final.gugur.create');
        Route::post('final/gugur/{kategori}', [KompetisiFinal::class, 'storeGugur'])->name('final.gugur.store');
        Route::get('final/{kategori}', [KompetisiFinal::class, 'index'])->name('final.index');
    });

    Route::get('ajax/penyisihan-1/{kategori}', [AjaxController::class, 'getPenyisihan1Tim'])->name('ajax.penyisihan1');
    Route::get('ajax/penyisihan-2/{kategori}', [AjaxController::class, 'getPenyisihan2Tim'])->name('ajax.penyisihan2');
    Route::get('ajax/final/{kategori}', [AjaxController::class, 'getFinalTim'])->name('ajax.final');
    Route::get('ajax/pesertas', [AjaxController::class, 'getPesertas'])->name('ajax.peserta');
    Route::get('ajax/mahasiswas', [AjaxController::class, 'getMahasiswas'])->name('ajax.mahasiswa');
    Route::get('ajax/tims', [AjaxController::class, 'getTims'])->name('ajax.tim');
    Route::get('ajax/nilai/{id}/{babak}', [AjaxController::class, 'getNilai'])->name('ajax.get-nilai');
    Route::post('ajax/nilai', [AjaxController::class, 'setNilai'])->name('ajax.set-nilai');
    Route::get('ajax/download/{path}/{type?}', [AjaxController::class, 'downloadFile'])->name('ajax.download');
    Route::get('ajax/images', [AjaxController::class, 'getImages'])->name('images.ajax');

    Route::get('post/', [PostController::class, 'index'])->name('post.index');
    Route::get('post/create', [PostController::class, 'create'])->name('post.create');
    Route::post('post/store', [PostController::class, 'store'])->name('post.store');
    Route::get('post/{post}/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::post('post/update/{post}', [PostController::class, 'update'])->name('post.update');
    Route::post('post/destroy/{post}', [PostController::class, 'destroy'])->name('post.destroy');

    Route::get('mail/', [MailController::class, 'getMailPage'])->name('mail.page');
    Route::post('mail/mahasiswa', [MailController::class, 'sendMailMahasiswa'])->name('mail.mahasiswa');
    Route::post('mail/tim', [MailController::class, 'sendMailTim'])->name('mail.tim');
    Route::post('mail/tim-p', [MailController::class, 'sendMailTimParticipation'])->name('mail.tim-participation');

    Route::get('export/penyisihan-1/{kategori}', [ExportExcelController::class, 'exportPenyisihan1'])->name('export.penyisihan-1');
    Route::get('export/penyisihan-2/{kategori}', [ExportExcelController::class, 'exportPenyisihan2'])->name('export.penyisihan-2');
    Route::get('export/final/{kategori}', [ExportExcelController::class, 'exportFinal'])->name('export.final');
    Route::get('export/tims', [ExportExcelController::class, 'exportTims'])->name('export.tims');
    Route::get('export/pesertas', [ExportExcelController::class, 'exportPesertas'])->name('export.pesertas');
    Route::get('export/mahasiswas', [ExportExcelController::class, 'exportMahasiswas'])->name('export.mahasiswas');
});
