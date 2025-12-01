<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    public function index()
    {
        $arsips = Arsip::latest()->get();
        return view('arsip.index', compact('arsips'));
    }

    public function create()
    {
        return view('arsip.create');
    }

    public function store(Request $request)
    {
        $file = $request->file('file')->store('arsip', 'public');

        Arsip::create([
            'judul'   => $request->judul,
            'tanggal' => $request->tanggal,
            'file'    => $file,
        ]);

        return redirect()->route('arsip.index')
            ->with('success', 'Arsip berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $arsip = Arsip::findOrFail($id);
        return view('arsip.edit', compact('arsip'));
    }

    public function update(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($arsip->file);
            $file = $request->file('file')->store('arsip', 'public');
        } else {
            $file = $arsip->file;
        }

        $arsip->update([
            'judul'   => $request->judul,
            'tanggal' => $request->tanggal,
            'file'    => $file,
        ]);

        return redirect()->route('arsip.index')
            ->with('success', 'Arsip berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $arsip = Arsip::findOrFail($id);
        Storage::disk('public')->delete($arsip->file);
        $arsip->delete();

        return redirect()->route('arsip.index')
            ->with('success', 'Arsip berhasil dihapus.');
    }
}
