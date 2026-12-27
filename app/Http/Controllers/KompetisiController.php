<?php

namespace App\Http\Controllers;

use App\Kategori;
use App\Ormawa;
use App\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KompetisiController extends Controller
{
    public function getPagesByCategory($kategori)
    {
        $kategoris = Kategori::get();
        $kat = Kategori::where('kategori', $kategori)->first();
        if (!$kat) {
            if ($kategori == 'animasi') {
                $himatif = Ormawa::where('nama_ormawa', 'Himatif')->first();
                $kat = new Kategori();
                $kat->id = (string) Str::uuid7();
                $kat->id_ormawa = $himatif?->id;
                $kat->nama_kategori = 'Animasi';
                $kat->kategori = 'animasi';
                $kat->setRelation('ormawa', $himatif);
                return view('pages.kompetisi.animasi', ['kategoris' => $kategoris, 'kategori' => $kat]);
            }
            abort(404);
        }
        $view = 'pages.kompetisi.' . $kat->kategori;
        if (!view()->exists($view)) {
            abort(404);
        }
        return view($view, ['kategoris' => $kategoris, 'kategori' => $kat]);
    }

    public function getPagePeserta($kategori)
    {
        if (count(Kategori::where('kategori', $kategori)->get()) <= 0) {
            abort(404);
        }
        $kategori = Kategori::with('tims')->where('kategori', $kategori)->get()->first();
        return view('pages.peserta_kategori', compact('kategori'));
    }

    public function getPesertasByCategory($kategori)
    {
        /*
            PPL 1
            Game 2
            BisTik 3
            SmartCity 4
            UIUX 5
            DataMining 6
            CPC 7
            CTF 8
            PKMGO 9
            KTI 10
        */
        /*  ========= Kendali Tahapan Perlombaan =========
         *  isikan pada array sesuai id tahapan lomba.
        */
        $kat_final = [];
        $kat_2 = [];



        $kategoris = Kategori::get();
        $kat = Kategori::where('kategori', $kategori)->first();
        if (!$kat) {
            if ($kategori == 'game') {
                $kat = Kategori::where('kategori', 'game-dev')->first();
            } else if ($kategori == 'game-dev') {
                $kat = Kategori::where('kategori', 'game')->first();
            }
        }

        if (!$kat) {
            abort(404);
        }
        $kategori = $kat;

        $babak = 1;

        if (in_array($kategori->id, $kat_2)) {
            $babak = 2;
        } else if (in_array($kategori->id, $kat_final)) {
            $babak = 3;
        }

        $tims = Tim::with(['nilais', 'mahasiswa', 'pesertas.mahasiswa', 'kategori'])
            ->where('id_kategori', $kategori->id)
            ->where('babak', $babak)
            ->paginate(20);

        foreach ($tims as $tim) {
            if (count($tim->nilais) != 0) {
                $tim->nilai = [$tim->nilais[count($tim->nilais) - 1]];
            }
        }
        return view('pages.peserta', compact('kategoris', 'tims', 'kategori', 'babak'));
    }
}
