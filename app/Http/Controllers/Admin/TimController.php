<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mahasiswa;
use App\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TimController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.pages.tims');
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $tim = Tim::with('pesertas.mahasiswa', 'kategori', 'submissions')->findOrFail($id);
        $this->authorizeTim($tim);
        return view('admin.pages.show_tim', compact('tim'));
    }

    private function authorizeTim(Tim $tim): void
    {
        if (!Auth::user()->ownsTim($tim)) {
            abort(403, 'Anda tidak memiliki akses ke tim ini.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        Session::put('last_edit_page_url', url()->previous());
        $tim = Tim::with('mahasiswa', 'pesertas.mahasiswa', 'kategori')->findOrFail($id);
        $this->authorizeTim($tim);
        $pesertas = [];
        foreach($tim->pesertas as $peserta){
            if($peserta->nim != $tim->mahasiswa->nim){
                array_push($pesertas, $peserta);
            }
        }

        return view('admin.pages.edit_tim', compact('tim', 'pesertas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $tim = Tim::with('kategori', 'pesertas')->findOrFail($id);
        $this->authorizeTim($tim);

        $request->validate([
            'nama_tim' => ['required', 'string', 'max:100', 'regex:/^[^<>]*$/u'],
            'ketua' => ['required', 'string', 'exists:mahasiswas,nim'],
        ]);

        $ketua = $tim->pesertas->firstWhere('nim', $request->ketua);
        if (!$ketua) {
            return redirect()->back()->with('error', 'Ketua harus anggota tim ini');
        }

        if (Tim::where('ketua_tim', $request->ketua)->where('id', '!=', $tim->id)->exists()) {
            return redirect()->back()->with('error', 'Tidak boleh merangkap sebagai ketua');
        }

        Tim::updateTim($id, $request->nama_tim, $request->ketua);
        return redirect()->route('admin.tim.index')->with('success', 'Tim Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tim = Tim::with('kategori')->findOrFail($id);
        $this->authorizeTim($tim);
        Tim::deleteTim($id);
        return redirect()->route('admin.tim.index')->with('success', 'Tim Berhasil Dihapus');
    }

    public function tandai($id)
    {
        $tim = Tim::with('pesertas', 'kategori')->findOrFail($id);
        $this->authorizeTim($tim);
        if($tim->starred == 0){
            if($tim->update(['starred' => 1])){
                return redirect()->back();
            }
        }else{
            if($tim->update(['starred' => 0])){
                return redirect()->back();
            }
        }
    }
}
