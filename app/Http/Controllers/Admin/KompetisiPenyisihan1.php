<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Kategori;
use App\Mahasiswa;
use App\Peserta;
use App\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Snowfire\Beautymail\Beautymail;

class KompetisiPenyisihan1 extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id_kategori)
    {
        // TODO : Return view with datatable
        $kategori = Kategori::where('kategori', $id_kategori)->get()->first();
        return view('admin.pages.penyisihan_1', compact('kategori'));
    }

    public function getSetNilaiPages()
    {
        $babak = 1;
        $tahap = "Penyisihan Tahap 1";
        $kategoris = Kategori::where('id_ormawa', Auth::user()->id_ormawa)->get();
        $tims = [];
        foreach ($kategoris as $kategori) {
            $tim = Tim::select('id', 'nama_tim', 'babak')
                ->where('id_kategori', $kategori->id)
                ->where('babak', $babak)
                ->get();
            foreach ($tim as $t) {
                array_push($tims, $t);
            }
        }
        return view('admin.pages.set_nilai', compact('tims', 'tahap', 'babak'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id_kategori)
    {
        // TODO : Return view create
        return 'Create ' . $id_kategori;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store($id_kategori, Request $request)
    {
        $kategori = Kategori::with('ormawa')->find($id_kategori);
        if (!$kategori) {
            $kategori = Kategori::with('ormawa')->where('kategori', $id_kategori)->first();
        }
        if (!$kategori) {
            abort(404);
        }

        if (isset($kategori->is_open) && !$kategori->is_open) {
            return redirect()->back()->with('error', 'Pendaftaran untuk kompetisi ' . $kategori->nama_kategori . ' sudah ditutup.');
        }

        $request->validate([
            'nama_tim' => ['required', 'string', 'max:100', 'regex:/^[^<>]*$/u'],
            'nama' => ['required', 'array', 'min:1', 'max:3'],
            'nim' => ['required', 'array', 'min:1', 'max:3'],
            'email' => ['required', 'array', 'min:1', 'max:3'],
            'no_hp' => ['required', 'array', 'min:1', 'max:3'],
        ]);

        $nama = array_values((array) $request->input('nama', []));
        $nim = array_values((array) $request->input('nim', []));
        $email = array_values((array) $request->input('email', []));
        $no_hp = array_values((array) $request->input('no_hp', []));

        if (count($nama) > 3 || count($nim) > 3 || count($email) > 3 || count($no_hp) > 3) {
            return redirect()->back()->with('error', 'Gagal mendaftar, jumlah anggota melebihi batas')->withInput();
        }

        $count = max(count($nama), count($nim), count($email), count($no_hp));
        $mahasiswas = [];
        for ($i = 0; $i < $count; $i++) {
            $mhs = [
                'nama' => trim((string) ($nama[$i] ?? '')),
                'nim' => trim((string) ($nim[$i] ?? '')),
                'email' => trim((string) ($email[$i] ?? '')),
                'no_hp' => trim((string) ($no_hp[$i] ?? '')),
            ];

            if ($i > 0 && $mhs['nama'] === '' && $mhs['nim'] === '' && $mhs['email'] === '' && $mhs['no_hp'] === '') {
                continue;
            }

            if ($mhs['nama'] === '' || preg_match('/[<>]/', $mhs['nama']) || mb_strlen($mhs['nama']) > 100) {
                return redirect()->back()->with('error', 'Gagal mendaftar, karena nama tidak valid')->withInput();
            }
            if (preg_match('/^[0-9]{12,13}$/', $mhs['nim']) == 0) {
                return redirect()->back()->with('error', 'Gagal mendaftar, karena NIM tidak sesuai')->withInput();
            }
            if ($i === 0) {
                if (preg_match('/^[a-zA-Z0-9._%+\-]+@mail\.unej\.ac\.id$/', $mhs['email']) == 0) {
                    return redirect()->back()->with('error', 'Gagal mendaftar, karena Email bukan email unej')->withInput();
                }
            } elseif (filter_var($mhs['email'], FILTER_VALIDATE_EMAIL) === false || mb_strlen($mhs['email']) > 255) {
                return redirect()->back()->with('error', 'Gagal mendaftar, karena Email anggota tidak valid')->withInput();
            }
            if (preg_match('/^[0-9+\-\s]{9,20}$/', $mhs['no_hp']) == 0) {
                return redirect()->back()->with('error', 'Gagal mendaftar, karena No HP tidak valid')->withInput();
            }

            $mahasiswas[] = $mhs;
        }

        if (count($mahasiswas) === 0) {
            return redirect()->back()->with('error', 'Gagal mendaftar, karena data ketua belum diisi');
        }

        $existing = Tim::where('ketua_tim', $mahasiswas[0]['nim'])->get();
        if (count($existing)) {
            return redirect()->back()->with('error', 'Gagal mendaftar, karena ' . $existing->first()->nama_tim . ' sudah menjadi ketua di tim lain');
        }

        try {
            $tim = DB::transaction(function () use ($mahasiswas, $kategori, $request) {
                $pesertas = [];
                foreach ($mahasiswas as $mahasiswa) {
                    $pesertas[] = Mahasiswa::createMahasiswa(
                        $mahasiswa['nim'],
                        $mahasiswa['nama'],
                        $mahasiswa['email'],
                        $mahasiswa['no_hp']
                    );
                }

                $tim = Tim::createTim($kategori->id, $pesertas[0], $request->nama_tim);

                foreach ($pesertas as $peserta) {
                    Peserta::linkPesertaToTim($peserta->nim, $tim->id);
                }

                return $tim;
            });
        } catch (\Throwable $e) {
            Log::error('Pendaftaran tim gagal: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mendaftar, karena data NIM tidak memenuhi syarat pendaftaran')->withInput();
        }

        try {
            $mailer = app()->make(Beautymail::class);
            $kode = $tim->submissionid;
            foreach ($mahasiswas as $mahasiswa) {
                if (empty($mahasiswa['nim']) || empty($mahasiswa['email'])) {
                    continue;
                }
                $email = trim($mahasiswa['email']);
                $mailer->send('mails.daftar', compact('tim', 'kategori', 'kode'), function ($message) use ($email, $kategori) {
                    $message
                        ->from(config('mail.from.address'), config('mail.from.name'))
                        ->to($email)
                        ->subject('Pendaftaran IDLe');
                });
                Log::info('Email pendaftaran berhasil dikirim ke: ' . $email . ' untuk tim: ' . $tim->nama_tim);
            }
        } catch (\Throwable $e) {
            Log::error('Gagal kirim email pendaftaran untuk tim [' . ($tim->nama_tim ?? '-') . ']: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
        }

        return redirect()->back()->with('success', 'Tim berhasil didaftarkan, silahkan cek email anda');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_kategori, $id)
    {
        return 'Show ' . $id_kategori . '_' . $id;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_kategori, $id)
    {
        return 'Edit ' . $id_kategori . '_' . $id;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tim = Tim::with('kategori')->findOrFail($id);
        if (!Auth::user()->ownsTim($tim)) {
            abort(403, 'Anda tidak memiliki akses ke tim ini.');
        }
        if (Tim::deleteTim($id)) {
            return redirect()->back()->with('Tim berhasil dihapus');
        }
        return redirect()->back()->with('Tim gagal dihapus');
    }
}
