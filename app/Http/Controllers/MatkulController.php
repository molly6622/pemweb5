<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function index()
    {
        $matkul = Matkul::all();
        return view('matkul.index', compact('matkul'));
    }

    public function create()
    {
        return view('matkul.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'    => 'required|unique:matkuls,kode|max:10',
            'nama'    => 'required|max:100',
            'jurusan' => 'required|max:100',
        ]);
        Matkul::create($request->only('kode', 'nama', 'jurusan'));
        return redirect()->route('matkul.index')
                         ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(Matkul $matkul)
    {
        return view('matkul.edit', compact('matkul'));
    }

    public function update(Request $request, Matkul $matkul)
    {
        $request->validate([
            'nama'    => 'required|max:100',
            'jurusan' => 'required|max:100',
        ]);
        $matkul->update($request->only('nama', 'jurusan'));
        return redirect()->route('matkul.index')
                         ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(Matkul $matkul)
    {
        $matkul->delete();
        return redirect()->route('matkul.index')
                         ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}