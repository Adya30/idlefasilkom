<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Kategori;
use App\Mahasiswa;
use App\Peserta;
use App\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\ParticipationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Snowfire\Beautymail\Beautymail;

class MailController extends Controller
{
    /**
     * Kirim daftar email peserta milik ormawa user (atau semua untuk superadmin).
     */
    private function scopedMahasiswasQuery()
    {
        $query = Mahasiswa::select('nim', 'nama', 'email');
        $user = Auth::user();

        if (!$user->isSuperadmin()) {
            $kategoriIds = Kategori::where('id_ormawa', $user->id_ormawa)->pluck('id');
            $timIds = Tim::whereIn('id_kategori', $kategoriIds)->pluck('id');
            $nims = Peserta::whereIn('id_tim', $timIds)->pluck('nim');
            $query->whereIn('nim', $nims);
        }

        return $query;
    }

    public function getMailPage()
    {
        $user = Auth::user();
        $kategoris = $user->isSuperadmin()
            ? Kategori::select('id')->get()
            : Kategori::select('id')->where('id_ormawa', $user->id_ormawa)->get();

        $tims = [];
        foreach ($kategoris as $kategori) {
            $tim = Tim::select('id', 'nama_tim')
                ->where('id_kategori', $kategori->id)
                ->get();
            foreach ($tim as $t) {
                array_push($tims, $t);
            }
        }

        $mahasiswas = $this->scopedMahasiswasQuery()->get();
        return view('admin.pages.mail', compact('tims', 'mahasiswas'));
    }

    public function sendMailMahasiswa(Request $request)
    {
        $request->validate([
            'pesan' => ['required', 'string', 'max:5000'],
            'emails' => ['required', 'array', 'max:500'],
            'emails.*' => ['email', 'max:255'],
        ]);

        $user = Auth::user();
        $allowedEmails = null;
        if (!$user->isSuperadmin()) {
            $allowedEmails = $this->scopedMahasiswasQuery()->pluck('email')->map(fn ($e) => strtolower(trim($e)))->all();
        }

        $text = $request->pesan;
        $mailer = app()->make(Beautymail::class);
        $emails = $request->emails ?? [];
        foreach ($emails as $email) {
            $email = trim($email);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }
            if ($allowedEmails !== null && !in_array(strtolower($email), $allowedEmails, true)) {
                continue;
            }
            $mhs = Mahasiswa::where('email', $email)->first();
            $nama = $mhs ? $mhs->nama : 'Peserta';
            try {
                $mailer->send('mails.send', compact('text', 'nama'), function ($message) use ($email) {
                    $message
                        ->from(config('mail.from.address'), config('mail.from.name'))
                        ->to($email)
                        ->subject('Pesan dari IDLe');
                });
                Log::info('Email broadcast berhasil dikirim ke mahasiswa: ' . $email);
            } catch (\Throwable $e) {
                Log::error('Gagal kirim email mahasiswa ke ' . $email . ': ' . $e->getMessage());
            }
        }
        return redirect()->route('admin.mail.page')->with('success', 'Pesan berhasil dikirim');
    }

    public function sendMailTim(Request $request)
    {
        $request->validate([
            'pesan' => ['required', 'string', 'max:5000'],
            'tims' => ['required', 'array', 'max:500'],
            'tims.*' => ['string'],
        ]);

        $mailer = app()->make(Beautymail::class);
        $text = $request->pesan;
        $tims = $request->tims ?? [];
        $user = Auth::user();
        foreach ($tims as $t) {
            $tim = Tim::with('pesertas.mahasiswa', 'kategori')->find($t);
            if (!$tim || !$user->ownsTim($tim)) {
                continue;
            }
            foreach ($tim->pesertas as $peserta) {
                if (!$peserta->mahasiswa || empty($peserta->mahasiswa->email)) {
                    continue;
                }
                $nama = $peserta->mahasiswa->nama;
                $email = trim($peserta->mahasiswa->email);
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }
                try {
                    $mailer->send('mails.send', compact('text', 'nama'), function ($message) use ($email) {
                        $message
                            ->from(config('mail.from.address'), config('mail.from.name'))
                            ->to($email)
                            ->subject('Pesan dari IDLe');
                    });
                    Log::info('Email broadcast berhasil dikirim ke tim ' . $tim->nama_tim . ' (' . $email . ')');
                } catch (\Throwable $e) {
                    Log::error('Gagal kirim email tim ke ' . $email . ': ' . $e->getMessage());
                }
            }
        }
        return redirect()->route('admin.mail.page')->with('success', 'Pesan berhasil dikirim');
    }

    public function sendMailTimParticipation(Request $request)
    {
        $request->validate([
            'tims' => ['required', 'array', 'max:500'],
            'tims.*' => ['string'],
        ]);

        $data = [
            'pengirim' => strtolower(Auth::user()->name) . '@idle-unej.my.id'
        ];
        $user = Auth::user();
        foreach ($request->tims as $t) {
            $tim = Tim::with('pesertas.mahasiswa', 'kategori')->find($t);
            if (!$tim || !$user->ownsTim($tim)) {
                continue;
            }
            $data['tim'] = $tim;
            $data['kategori'] = $tim->kategori->nama_kategori ?? '-';
            $mahasiswa = [];
            foreach ($tim->pesertas as $peserta) {
                if ($peserta->mahasiswa) {
                    array_push($mahasiswa, $peserta->mahasiswa);
                }
            }
            $data['peserta'] = $mahasiswa;
            foreach ($tim->pesertas as $peserta) {
                if (!$peserta->mahasiswa || empty($peserta->mahasiswa->email)) {
                    continue;
                }
                $email = trim($peserta->mahasiswa->email);
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }
                Mail::to($email)->send(new ParticipationMail([$data]));
            }
        }
        return redirect()->route('admin.mail.page')->with('success', 'Pesan berhasil dikirim');
    }
}
