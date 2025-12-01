<?php

namespace App\Http\Controllers;

use App\Models\Bk;
use Illuminate\Http\Request;

class BkController extends Controller
{
    public function index()
    {
        $bks = Bk::latest()->get();
        return view('bk.index', compact('bks'));
    }

    public function create()
    {
        return view('bk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tanggal' => 'nullable|date',
        ]);

        Bk::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('bk.index')->with('success', 'Informasi BK berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $bk = Bk::findOrFail($id);
        return view('bk.edit', compact('bk'));
    }

    public function update(Request $request, $id)
    {
        $bk = Bk::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tanggal' => 'nullable|date',
        ]);

        $bk->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('bk.index')->with('success', 'Informasi BK berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Bk::destroy($id);

        return redirect()->route('bk.index')->with('success', 'Informasi BK berhasil dihapus!');
    }
}