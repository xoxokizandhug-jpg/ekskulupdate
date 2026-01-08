<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $data = Jurusan::orderBy('id_jurusan','desc')->get();
        return view('master.jurusan.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_jurusan' => 'required|max:255']);
        Jurusan::create($request->only('nama_jurusan'));
        return back()->with('success', 'Jurusan ditambahkan');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('master.jurusan.edit', ['row' => $jurusan]);
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate(['nama_jurusan' => 'required|max:255']);
        $jurusan->update($request->only('nama_jurusan'));
        return redirect()->route('jurusan.index')->with('success', 'Jurusan diupdate');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return back()->with('success', 'Jurusan dihapus');
    }
}
