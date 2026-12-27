<?php

namespace App\Http\Controllers;

use App\Kategori;
use App\Ormawa;
use App\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $kategoris = Kategori::get();

        // Pastikan kategori Animasi ikut tampil di beranda jika belum ada di database
        if (!$kategoris->contains('kategori', 'animasi')) {
            $himatif = Ormawa::where('nama_ormawa', 'Himatif')->first();
            $animasi = new Kategori();
            $animasi->id = (string) Str::uuid7();
            $animasi->id_ormawa = $himatif?->id;
            $animasi->nama_kategori = 'Animasi';
            $animasi->kategori = 'animasi';
            $animasi->setRelation('ormawa', $himatif);
            $kategoris->push($animasi);
        }

        // Urutan baku card lomba IDLe 2026:
        // Himasif (ISIC): PPL/Software Dev, Bisnis TIK, Smart City
        // Himatif (ITeC): UI/UX, IoT, Game Development, Animasi (runtut setelah Smart City)
        // HMIF (I-COM): CPC, KTI
        // UKM LAOS (LAOS Arena): CTF
        $order = [
            'ppl' => 1, 'software' => 1,
            'bisnis-tik' => 2, 'bisnis-development' => 2,
            'smart-city' => 3,
            'uiux' => 4,
            'iot' => 5,
            'game' => 6, 'gamedev' => 6, 'game-dev' => 6,
            'animasi' => 7,
            'cpc' => 8,
            'kti' => 9,
            'ctf' => 10,
        ];

        $kategoris = $kategoris->sortBy(function($kat) use ($order) {
            return $order[$kat->kategori] ?? 99;
        })->values();

        $posts = Post::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(8);
//        return $posts;
        return view('pages.home', compact('kategoris', 'posts'));
    }

    public function berita(Request $request)
    {
        $kategoris = Kategori::get();
        $search = trim((string) $request->query('q', ''));

        $posts = Post::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('pages.berita', compact('kategoris', 'posts', 'search'));
    }

    public function faq()
    {
        $kategoris = Kategori::get();
        return view('pages.faq', compact('kategoris'));
    }

    public function ask(Request $request)
    {
        $no_isic = '6289687331240';     // Himasif (ISIC) - Febbyna Jasmine
        $no_itec = '6287711713783';     // HIMATIF (ITeC) - Richo
        $no_icom = '6285233116110';     // HMIF (I-COM) - Sefia
        $no_laos = '6285607914835';     // UKM LAOS (LAOS Arena) - Dina

        $URl = "api.whatsapp.com/send?phone=%T%&text=%M%";

        $data = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'nama_tim' => ['nullable', 'string', 'max:100'],
            'pesan' => ['required', 'string', 'max:1000'],
        ]);

        $kategori = $data['kategori'];
        $raw_pesan = rawurlencode("Halo... Saya dari tim *".($data['nama_tim'] ?? '')."* Kategori *".$kategori."* ingin bertanya: ".$data['pesan']);

        if($kategori=="Software Dev" || $kategori=="Business Dev" || $kategori=="Smart City" || $kategori=="PPL" || $kategori=="Bisnis TIK" || $kategori=="PKM-GO" )
        {
            $target = $no_isic;
        }else if($kategori=="UI/UX" || $kategori=="IoT" || $kategori=="IOT" || $kategori=="Game Dev" || $kategori=="Animasi" || $kategori=="Data Mining"){
            $target = $no_itec;
        }else if($kategori=="CPC" || $kategori=="KTI" || $kategori=="Game" || $kategori=="PAP" ){
            $target = $no_icom;
        }else if($kategori=="CTF" ){
            $target = $no_laos;
        }else{
            $target = $no_itec;
        }

        $orig = array("%T%", "%M%");
        $mod  = array($target, $raw_pesan);

        $pesan = str_replace($orig, $mod, $URl);
        return redirect('https://'.$pesan);
    }

}
