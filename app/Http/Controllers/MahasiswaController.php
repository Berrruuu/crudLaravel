<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::orderBy('nim')->get();
        return view('mahasiswa.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required',
            'jurusan' => 'required',
            'provinsi' => 'required',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->back()->with('success','Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim' => "required|unique:mahasiswa,nim,$id",
            'nama' => 'required',
            'jurusan' => 'required',
            'provinsi' => 'required',
        ]);

        $mahasiswa->update($request->all());

        return redirect()->back()->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);
        return redirect()->back()->with('success','Data berhasil dihapus');
    }
}

