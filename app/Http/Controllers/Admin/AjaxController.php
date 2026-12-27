<?php

namespace App\Http\Controllers\Admin;

use App\Kategori;
use App\Mahasiswa;
use App\Penilaian;
use App\Post;
use App\PostImage;
use App\Submission;
use App\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Controllers\Controller;


class AjaxController extends Controller
{
    public function getPost()
    {
        return DataTables::of(Post::with('user')->orderBy('created_at', 'desc')->get())->make(true);
    }

    /**
     * Cari kategori dari id atau slug, lalu pastikan user berhak mengelolanya.
     */
    private function resolveKategori($kategori): Kategori
    {
        $kat = Kategori::where('id', $kategori)->orWhere('kategori', $kategori)->first();
        if (!$kat || !Auth::user()->ownsKategori($kat)) {
            abort(403, 'Anda tidak memiliki akses ke kategori ini.');
        }
        return $kat;
    }

    public function getPenyisihan1Tim($kategori)
    {
        $kategori = $this->resolveKategori($kategori);
        $data = Tim::with('mahasiswa', 'pesertas.mahasiswa', 'submissions')
            ->where('id_kategori', $kategori->id)
            ->where('babak', '=', 1)
            //            ->orderBy('created_at', 'desc')
            ->get();
        $index = 1;
        foreach ($data as $d) {
            $d->no = $index++;
            $d->nama_tim = e($d->nama_tim);
            if ($d->mahasiswa) {
                $d->mahasiswa->nama = e($d->mahasiswa->nama);
            }
            $anggota = [];
            foreach ($d->pesertas as $p) {
                if ($p->mahasiswa) {
                    $p->mahasiswa->nama = e($p->mahasiswa->nama);
                    array_push($anggota, $p->mahasiswa->nama);
                }
            }

            $d->submission = Submission::where('token', $d->submissionid)
                ->orderBy('created_at', 'desc')
                ->get()
                ->first();
            $d->anggota = implode(', ', $anggota);
        }

        return DataTables::of($data)->make(true);
    }

    public function getPenyisihan2Tim($kategori)
    {
        $kategori = $this->resolveKategori($kategori);
        $data = Tim::with('mahasiswa', 'pesertas.mahasiswa', 'submissions')
            ->where('id_kategori', $kategori->id)
            ->where('babak', '=', 2)
            //            ->orderBy('created_at', 'desc')
            ->get();
        $index = 1;
        foreach ($data as $d) {
            $d->no = $index++;
            $d->nama_tim = e($d->nama_tim);
            if ($d->mahasiswa) {
                $d->mahasiswa->nama = e($d->mahasiswa->nama);
            }
            $anggota = [];
            foreach ($d->pesertas as $p) {
                if ($p->mahasiswa) {
                    $p->mahasiswa->nama = e($p->mahasiswa->nama);
                    array_push($anggota, $p->mahasiswa->nama);
                }
            }

            $d->submission = Submission::where('token', $d->submissionid)
                ->orderBy('created_at', 'desc')
                ->get()
                ->first();
            $d->anggota = implode(', ', $anggota);
        }

        return DataTables::of($data)->make(true);
    }

    public function getFinalTim($kategori)
    {
        $kategori = $this->resolveKategori($kategori);
        $data = Tim::with('mahasiswa', 'pesertas.mahasiswa')
            ->where('id_kategori', $kategori->id)
            ->where('babak', '=', 3)
            //            ->orderBy('created_at', 'desc')
            ->get();
        $index = 1;
        foreach ($data as $d) {
            $d->no = $index++;
            $d->nama_tim = e($d->nama_tim);
            if ($d->mahasiswa) {
                $d->mahasiswa->nama = e($d->mahasiswa->nama);
            }
            $anggota = [];
            foreach ($d->pesertas as $p) {
                if ($p->mahasiswa) {
                    $p->mahasiswa->nama = e($p->mahasiswa->nama);
                    array_push($anggota, $p->mahasiswa->nama);
                }
            }

            $d->submission = Submission::where('token', $d->submissionid)
                ->orderBy('created_at', 'desc')
                ->get()
                ->first();
            $d->anggota = implode(', ', $anggota);
        }

        return DataTables::of($data)->make(true);
    }

    public function getPesertas()
    {
        $id_ormawa = Auth::user()->id_ormawa ?? null;
        if ($id_ormawa) {
            $kategoris = Kategori::where('id_ormawa', $id_ormawa)->get();
        } else {
            $kategoris = Kategori::get();
        }

        $pesertas = [];
        $no = 1;
        foreach ($kategoris as $kategori) {
            $tims = Tim::with(['pesertas.mahasiswa', 'kategori'])
                ->where('id_kategori', $kategori->id)
                ->get();

            foreach ($tims as $tim) {
                foreach ($tim->pesertas as $peserta) {
                    if (!$peserta->mahasiswa) {
                        continue;
                    }
                    $item = new \stdClass();
                    $item->no = $no++;
                    $item->nim = e($peserta->mahasiswa->nim);
                    $item->nama = e($peserta->mahasiswa->nama);
                    $item->nama_tim = e($tim->nama_tim);
                    $item->email = e($peserta->mahasiswa->email);
                    $item->no_hp = e($peserta->mahasiswa->no_hp);
                    $item->id_tim = $tim->id;
                    $pesertas[] = $item;
                }
            }
        }

        return DataTables::of($pesertas)->make(true);
    }

    public function getMahasiswas()
    {
        return $this->getPesertas();
    }

    public function getTims()
    {
        $kategoris = Kategori::where('id_ormawa', Auth::user()->id_ormawa)->get();
        $tims = [];
        $no = 1;
        foreach ($kategoris as $kategori) {
            foreach (Tim::with('mahasiswa', 'kategori')->where('id_kategori', $kategori->id)->get() as $tim) {
                $tim->no = $no++;
                $tim->nama_tim = e($tim->nama_tim);
                if ($tim->mahasiswa) {
                    $tim->mahasiswa->nama = e($tim->mahasiswa->nama);
                }
                if ($tim->kategori) {
                    $tim->kategori->nama_kategori = e($tim->kategori->nama_kategori);
                }
                array_push($tims, $tim);
            }
        }
        return DataTables::of($tims)->make(true);
    }

    public function downloadFile($id, $type = null)
    {
        $file = Submission::with('tim.kategori')
            ->where('token', $id)
            ->orWhere('id', $id)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$file) {
            return redirect()->back()->with('error', 'File not found');
        }

        // Cegah akses lintas ormawa.
        if (!Auth::user()->ownsTim($file->tim)) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        $relative_path = $file->file_path;
        $label = '';

        if ($type && !empty($file->data)) {
            $extra = json_decode($file->data, true);
            if (is_array($extra) && isset($extra[$type]) && is_string($extra[$type])) {
                $relative_path = $extra[$type];
                $label = '_' . strtoupper(preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $type));
            }
        }

        // File baru disimpan di storage privat; file lama masih di public/uploads.
        $disk = Storage::disk('public_uploads');
        if (is_string($relative_path) && $relative_path !== '' && $disk->exists($relative_path)) {
            $file_path = $disk->path($relative_path);
        } else {
            // Fallback file lama di public/uploads, tetap dibatasi ke folder uploads.
            $legacy_path = realpath(public_path('uploads/' . ltrim(str_replace('\\', '/', (string) $relative_path), '/')));
            $uploads_root = realpath(public_path('uploads'));
            $file_path = ($legacy_path && $uploads_root && str_starts_with($legacy_path, $uploads_root . DIRECTORY_SEPARATOR) && is_file($legacy_path))
                ? $legacy_path
                : null;
        }

        if (!$file_path || !is_file($file_path)) {
            return redirect()->back()->with('error', 'File not found');
        }

        // Ambil ekstensi
        $extension = pathinfo($file_path, PATHINFO_EXTENSION);

        // Gabungkan nama file
        $kategoriName = $file->tim->kategori->nama_kategori ?? 'Lomba';
        $timName = $file->tim->nama_tim ?? 'Tim';
        $judul = $file->judul ?? 'Final';

        $name = $kategoriName . '_' . $timName . '_' . $judul . $label;

        // Replace karakter ilegal dengan underscore
        $name = preg_replace('/[\/\\\:\*\?"<>\|\r\n]/', '_', $name);

        // Tambahkan ekstensi
        $name .= '.' . $extension;

        return response()->download($file_path, $name);
    }



    public function getTimsData()
    {
        $kategoris = Kategori::with('tims')->get();
        $colors = ['#e6194b', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#46f0f0', '#f032e6', '#bcf60c', '#fabebe', '#008080', '#e6beff', '#9a6324', '#fffac8', '#800000', '#aaffc3', '#808000', '#ffd8b1', '#000075', '#808080', '#ffffff', '#000000'];
        $labels = [];
        $values = [];
        foreach ($kategoris as $key => $kategori) {
            array_push($labels, $kategori->nama_kategori);
            array_push($values, count($kategori->tims));
        }
        return [
            "color" => $colors,
            "label" => $labels,
            "value" => $values
        ];
    }

    public function getMahasiswasData()
    {
        $_prodi = ['Sistem Informasi', 'Teknologi Informasi', 'Informatika'];
        $mahasiswas = Mahasiswa::get();

        $_angkatan = [];
        // Ambil semua angkatan yang ada dari data mahasiswa
        foreach ($mahasiswas as $mahasiswa) {
            $ang = "20" . substr(($mahasiswa->nim . ''), 0, 2);
            if (!in_array($ang, $_angkatan)) {
                $_angkatan[] = $ang;
            }
        }
        
        // Urutkan angkatan
        sort($_angkatan);
        
        // Fallback jika belum ada data mahasiswa
        if (empty($_angkatan)) {
            $_angkatan = ['2024'];
        }

        $data = [];

        foreach ($_prodi as $prodi) {
            $dd = [];
            foreach ($_angkatan as $angkatan) {
                $dd[$angkatan] = 0;
            }
            $data[$prodi] = $dd;
        }

        foreach ($mahasiswas as $mahasiswa) {
            $ang = "20" . substr(($mahasiswa->nim . ''), 0, 2);
            $prodi = substr(($mahasiswa->nim . ''), -4, 1);

            $prodi = $prodi == 1 ? "Sistem Informasi" : ($prodi == 2 ? "Teknologi Informasi" : "Informatika");
            
            if (isset($data[$prodi][$ang])) {
                $data[$prodi][$ang]++;
            }
        }

        return ["data" => $data, "angkatan" => $_angkatan, "prodi" => $_prodi];
    }

    public function getNilai($id, $babak)
    {
        if (!$id || $id == -1) {
            return '';
        }

        $tim = Tim::with('kategori')->find($id);
        if (!$tim || !Auth::user()->ownsTim($tim)) {
            abort(403);
        }

        $penilaian = Penilaian::select('nilai')
            ->where('id_tim', $id)
            ->where('babak', (int) $babak)
            ->first();

        return $penilaian ? (string)$penilaian->nilai : '';
    }

    public function setNilai(Request $request)
    {
        $request->validate([
            'tim' => 'required|string|exists:tims,id',
            'nilai' => 'required|numeric|min:0|max:100',
            'babak' => 'required|integer|in:1,2,3'
        ]);

        $tim = Tim::with('kategori')->find($request->tim);
        if (!$tim || !Auth::user()->ownsTim($tim)) {
            abort(403, 'Anda tidak memiliki akses ke tim ini.');
        }

        $status = Penilaian::setNilai($tim->id, $request->nilai, (int) $request->babak);
        return $status == true ? 1 : 0;
    }

    public function getImages()
    {
        $images = PostImage::get();
        foreach ($images as $image) {
            $image->url = URL::to('/') . $image->url;
        }

        return $images;
    }
}
