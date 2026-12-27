<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.pages.peserta');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $id
     * @return \Illuminate\Http\Response
     */
    private function authorizeMahasiswa(Mahasiswa $mahasiswa): void
    {
        $user = Auth::user();
        if ($user->isSuperadmin()) {
            return;
        }

        $allowed = $mahasiswa->pesertas->contains(function ($peserta) use ($user) {
            return $user->ownsTim($peserta->tim);
        });

        if (!$allowed) {
            abort(403, 'Anda tidak memiliki akses ke peserta ini.');
        }
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with('pesertas.tim.kategori')->findOrFail($id);
        $this->authorizeMahasiswa($mahasiswa);
        return view('admin.pages.show_peserta', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  string  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::with('pesertas.tim.kategori')->findOrFail($id);
        $this->authorizeMahasiswa($mahasiswa);
        return view('admin.pages.edit_peserta', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::with('pesertas.tim.kategori')->findOrFail($id);
        $this->authorizeMahasiswa($mahasiswa);

        $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[^<>]*$/u'],
            'email' => 'required|email|max:255',
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ]);

        Mahasiswa::updateMahasiswa($id, $request->nama, $request->email, $request->no_hp);
        return redirect()->route('admin.peserta.index')->with('success', 'Data peserta berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
