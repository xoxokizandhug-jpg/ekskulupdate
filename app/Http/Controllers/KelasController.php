<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $data = Kelas::orderBy('id_kelas','desc')->get();
        return view('master.kelas.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_kelas' => 'required|max:255']);
        Kelas::create($request->only('nama_kelas'));
        return back()->with('success', 'Kelas ditambahkan');
    }

    public function edit(Kelas $kela) // default route-model uses {kela}
    {
        return view('master.kelas.edit', ['row' => $kela]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $request->validate(['nama_kelas' => 'required|max:255']);
        $kela->update($request->only('nama_kelas'));
        return redirect()->route('kelas.index')->with('success', 'Kelas diupdate');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return back()->with('success', 'Kelas dihapus');
    }
}
