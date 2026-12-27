<?php

namespace App\Http\Controllers\Admin;

use App\Exports\MahasiswaExport;
use App\Exports\OrmawaPesertaExport;
use App\Exports\PesertaExport;
use App\Exports\TimExport;
use App\Http\Controllers\Controller;
use App\Kategori;
use App\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ExportExcelController extends Controller
{
    private function authorizeKategori($kategori): Kategori
    {
        $kat = Kategori::findOrFail($kategori);
        if (!Auth::user()->ownsKategori($kat)) {
            abort(403, 'Anda tidak memiliki akses ke kategori ini.');
        }
        return $kat;
    }

    public function exportPenyisihan1($kategori){
        $kat = $this->authorizeKategori($kategori);
        $safe_nama = str_replace(['/', '\\'], '-', $kat->nama_kategori);
        return Excel::download(new PesertaExport($kat->id), "Peserta Tahap 1 $safe_nama.xlsx");
    }

    public function exportPenyisihan2($kategori){
        $kat = $this->authorizeKategori($kategori);
        $safe_nama = str_replace(['/', '\\'], '-', $kat->nama_kategori);
        return Excel::download(new PesertaExport($kat->id, 2), "Peserta Tahap 2 $safe_nama.xlsx");
    }

    public function exportFinal($kategori){
        $kat = $this->authorizeKategori($kategori);
        $safe_nama = str_replace(['/', '\\'], '-', $kat->nama_kategori);
        return Excel::download(new PesertaExport($kat->id, 3), "Peserta Final $safe_nama.xlsx");
    }

    public function exportTims(){
        $user = Auth::user();
        $idOrmawa = $user->isSuperadmin() ? null : $user->id_ormawa;
        return Excel::download(new TimExport($idOrmawa), 'Tim Seluruh Lomba IDLe.xlsx');
    }

    public function exportPesertas(){
        $id_ormawa = Auth::user()->id_ormawa ?? null;
        $nama_ormawa = str_replace(['/', '\\'], '-', Auth::user()->name ?? 'Ormawa');
        return Excel::download(new OrmawaPesertaExport($id_ormawa), "Daftar Peserta $nama_ormawa IDLe.xlsx");
    }

    public function exportMahasiswas(){
        return $this->exportPesertas();
    }
}
