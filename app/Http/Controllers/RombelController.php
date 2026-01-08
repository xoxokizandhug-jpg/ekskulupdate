<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    public function index()
    {
        $data = Rombel::with(['kelas','jurusan'])->orderBy('id_rombel','desc')->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $jurusan = Jurusan::orderBy('nama_jurusan')->get();

        return view('master.rombel.index', compact('data','kelas','jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer',
            'id_jurusan' => 'required|integer',
            'nama_rombel' => 'required|max:255',
        ]);

        Rombel::create($request->only('id_kelas','id_jurusan','nama_rombel'));
        return back()->with('success', 'Rombel ditambahkan');
    }

    public function edit(Rombel $rombel)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $jurusan = Jurusan::orderBy('nama_jurusan')->get();
        return view('master.rombel.edit', ['row' => $rombel, 'kelas'=>$kelas, 'jurusan'=>$jurusan]);
    }

    public function update(Request $request, Rombel $rombel)
    {
        $request->validate([
            'id_kelas' => 'required|integer',
            'id_jurusan' => 'required|integer',
            'nama_rombel' => 'required|max:255',
        ]);

        $rombel->update($request->only('id_kelas','id_jurusan','nama_rombel'));
        return redirect()->route('rombel.index')->with('success', 'Rombel diupdate');
    }

    public function destroy(Rombel $rombel)
    {
        $rombel->delete();
        return back()->with('success', 'Rombel dihapus');
    }
}
